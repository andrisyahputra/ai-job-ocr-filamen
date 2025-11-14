<?php

namespace App\Service;

use Illuminate\Support\Facades\Http;

class GeminiAIService extends Helpers
{
    public function parseReceipt(string $text): ?array
    {
        $apiKey = env('GEMINI_API_KEY');

        // $prompt = "
        //         Ubah teks struk belanja berikut menjadi JSON valid.
        //         Hanya balikan JSON tanpa penjelasan apapun.

        //         Format JSON:
        //         {
        //         \"date\": \"yyyy-mm-dd\",
        //         \"total\": number,
        //         \"items\": [
        //         {\"name\": \"Nama Barang\", \"qty\": number, \"price\": number}
        //         ]
        //         }

        //         Teks struk:
        //         $text
        //         ";
        $prompt = <<<PROMPT
                Ubah teks struk belanja berikut menjadi format JSON tanpa penjelasan tambahan apa pun.
                Contoh format JSON yang diharapkan:
                {
                "date": "2025-06-17",
                "items": [
                    { "name": "Indomie", "qty": 1, "price": 3000, "subtotal": 3000 },
                    { "name": "Aqua", "qty": 2, "price": 2500, "subtotal": 5000 }
                ],
                "total": 8000
                }
                Teks struk:
                $text
                PROMPT;

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}";

        $response = Http::post($url, [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ]
        ]);

        // Kalau gagal, tampilkan lengkap
        if (!$response->successful()) {
            dd([
                'status' => $response->status(),
                'body' => $response->body(),
                'reason' => 'API FAILED'
            ]);
        }

        // Ambil teks AI dari bagian yang benar
        $raw = $response->json('candidates.0.content.parts.0.text');

        if (!$raw) {
            dd([
                'raw_response' => $response->json(),
                'reason' => 'EMPTY RAW TEXT'
            ]);
        }

        // Bersihkan ke JSON final
        return $this->cleanCohereResponse($raw);
    }
}
