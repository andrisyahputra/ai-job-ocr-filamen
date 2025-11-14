<?php

namespace App\Jobs;

use App\Models\Transaksi;
use App\Service\GeminiAIService;
use App\Service\Helpers;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class AiParsedJob implements ShouldQueue
{
    use Queueable;

    private $record;
    /**
     * Create a new job instance.
     */
    public function __construct(Transaksi $record)
    {
        //
        $this->record = $record;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        $helper = app(Helpers::class);
        $ai = new GeminiAIService();
        $parsed = $ai->parseReceipt($this->record->note);
        $this->record->date_shop = $parsed['date'] ?? null;
        $this->record->total = $parsed['total'] ?? 0;
        // $record->date_shop = $parsed['date'] ?? null;
        $this->record->parsed_data = $parsed['items'] ?? [];

        $dataclean = $helper->extractSpecialFieldsAndCleanItems($parsed['items'] ?? []);
        $this->record->change = $dataclean['extractedFields']['kembalian'] ?? 0;

        $this->record->save();

        foreach ($dataclean['cleanedItems'] ?? [] as $value) {
            $this->record->items()->create($value);
        }
    }
}
