<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TransaksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required(),
                DatePicker::make('date_shop'),
                TextInput::make('change')
                    ->numeric(),
                TextInput::make('total')
                    ->numeric(),
                Textarea::make('note')
                    ->columnSpanFull(),
                FileUpload::make('receipt_image')
                    ->image(),
                TextInput::make('parsed_data'),
            ]);
    }
}
