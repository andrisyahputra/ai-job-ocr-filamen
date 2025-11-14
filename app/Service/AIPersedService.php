<?php

namespace App\Service;

use Illuminate\Support\Facades\Http;

class AIPersedService extends Helpers
{
    public function parseWithAi(string $text): ?array
    {
        $apiKey = env('COHERE_API_KEY'); // simpan di .env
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

        $response = Http::withToken($apiKey)->post(
            'https://api.cohere.ai/v1/generate',
            [
                'model' => 'command',
                'prompt' => $prompt,
                'max_tokens' => 500,
                'temperature' => 0.2,
            ]
        );

        if (!$response->successful()) {
            return null;
        }

        $raw = $response->json('generations.0.text');
        $onlyJson = $this->cleanCohereResponse($raw);
        // $onlyJson = $this->cleanCohereResponse($raw);

        return $onlyJson;
        // return json_decode($onlyJson, true);
    }

    //     private function cleanCohereResponse(string $text): string
    // private function cleanCohereResponse(string $text): string
//     {
//         // Bersihkan teks dari karakter tambahan sebelum/ setelah JSON
//         $start = strpos($text, '{');
//         $end = strrpos($text, '}');

    //         if ($start === false || $end === false) {
//             return '{}';
//         }

    //         return substr($text, $start, $end - $start + 1);
//     }
}