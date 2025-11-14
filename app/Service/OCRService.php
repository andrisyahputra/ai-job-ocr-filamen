<?php

namespace App\Service;

use thiagoalessio\TesseractOCR\TesseractOCR;

class OCRService
{
    public function extractTextFromImage(string $path)
    {

        // Jika path sudah absolute, gunakan langsung
        if (!str_starts_with($path, '/')) {
            $path = public_path($path);
        }

        if (!file_exists($path)) {
            throw new \Exception("Image not found: " . $path);
        }

        return (new TesseractOCR($path))
            ->lang('ind')
            ->run();
    }
}