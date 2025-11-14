<?php

namespace App\Filament\Resources\Transaksis\Pages;

use App\Filament\Resources\Transaksis\TransaksiResource;
use App\Service\AIPersedService;
use App\Service\GeminiAIService;
use App\Service\Helpers;
use App\Service\OCRService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateTransaksi extends CreateRecord
{
    private $helper;
    protected static string $resource = TransaksiResource::class;

    protected function afterCreate()
    {
        $this->helper = app(Helpers::class);
        try {
            //code...
            $record = $this->record;
            // dd($record);
            if ($record->receipt_image) {
                $path = storage_path("app/public/{$record->receipt_image}");

                // $path = Storage::disk('public')->path($record->receipt_image);
                // $path = Storage::disk('private/struk')->path($record->receipt_image);

                $ocr = new OCRService();
                $text = $ocr->extractTextFromImage($path);


                $ai = new GeminiAIService();
                $parsed = $ai->parseReceipt($text);
                // dd($parsed);
                $record->note = $text;
                $record->date_shop = $parsed['date'] ?? null;
                $record->total = $parsed['total'] ?? 0;
                // $record->date_shop = $parsed['date'] ?? null;
                $record->parsed_data = $parsed['items'] ?? [];



                $dataclean = $this->helper->extractSpecialFieldsAndCleanItems($parsed['items'] ?? []);
                $record->change = $dataclean['extractedFields']['kembalian'] ?? 0;
                $record->save();
                foreach ($dataclean['cleanedItems'] ?? [] as $value) {
                    $record->items()->create($value);
                }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}