<?php

namespace App\Service;

use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use thiagoalessio\TesseractOCR\TesseractOCR;

class Helpers
{
    public static function cleanCohereResponse(string $responseText): ?array
    {
        // Hapus teks di awal sebelum karakter { atau [
        $cleaned = trim(preg_replace('/^[^\[\{]+/', '', $responseText));

        // Optional: hapus trailing teks setelah JSON ditutup
        $closingPos = strrpos($cleaned, '}');
        if ($closingPos !== false) {
            $cleaned = substr($cleaned, 0, $closingPos + 1);
        }

        try {
            return json_decode($cleaned, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            Log::warning('Gagal decode JSON AI: ' . $e->getMessage(), [
                'response' => $responseText,
                'cleaned' => $cleaned,
            ]);
            return null;
        }
    }

    public function extractSpecialFieldsAndCleanItems(array $items): array
    {
        // Nama item yang dianggap bukan barang
        $unwantedNames = ['subtotal', 'total', 'vat', 'kembalian'];

        $cleanedItems = [];
        $extractedFields = [];

        foreach ($items as $item) {

            // Jika tidak ada nama item → skip
            if (!isset($item['name'])) {
                continue;
            }

            // Normalisasi nama
            $name = strtolower($item['name']);

            // Jika termasuk item khusus (subtotal, total, dll)
            if (in_array($name, $unwantedNames, true)) {

                // simpan kolom sesuai nama
                $column = $name;

                // Ambil nilai (pakai Subtotal > Price > null)
                $value = $item['Subtotal'] ?? $item['Price'] ?? null;

                // Masukkan ke extractedFields
                $extractedFields[$column] = $value;

            } else {
                // Jika bukan item khusus, masukkan ke items biasa
                $cleanedItems[] = $item;
            }
        }

        return [
            'cleanedItems' => $cleanedItems,
            'extractedFields' => $extractedFields,
        ];
    }
}
