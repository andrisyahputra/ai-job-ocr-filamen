<?php

namespace App\Filament\Resources\Transaksis;

use App\Filament\Resources\Transaksis\Pages\CreateTransaksi;
use App\Filament\Resources\Transaksis\Pages\EditTransaksi;
use App\Filament\Resources\Transaksis\Pages\ListTransaksis;
use App\Filament\Resources\Transaksis\Pages\ViewTransaksi;
use App\Filament\Resources\Transaksis\Schemas\TransaksiForm;
use App\Filament\Resources\Transaksis\Schemas\TransaksiInfolist;
use App\Filament\Resources\Transaksis\Tables\TransaksisTable;
use App\Models\Transaksi;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Transaksi';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('judul')
                ->label('judul')
                ->required(),
            FileUpload::make('receipt_image')
                ->image()
                ->directory('struk')
                ->openable()
                ->downloadable()
                ->preserveFilenames()
                ->label('Foto Struk')
                ->required()
        ]);
        // return TransaksiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TransaksiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table->columns(
            components: [
                TextColumn::make('judul')
                    ->label('judul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('date_shop')
                    ->label('Tanggal Belanja')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('idr'),
                ImageColumn::make('receipt_image'),
                TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Jumlah Items')
            ]
        )->filters([

                ])->actions([
                    Action::make('Lihat Items')
                        ->icon('heroicon-o-eye')
                        ->modalHeading('Detail Items')
                        ->modalSubmitAction(false) // Tidak ada tombol submit
                        ->color('info')
                        ->modalCancelActionLabel('Tutup')
                        ->action(fn() => null) // Karena cuma view, tidak melakukan aksi
                        ->modalContent(function ($record): View {
                            return view(
                                'filament.components.items-list',
                                [
                                    'items' => $record->items,
                                ]
                            );
                        }),
                    EditAction::make(),
                    ViewAction::make(),
                    DeleteAction::make()
                ])->bulkActions([
                    BulkActionGroup::make([
                        DeleteBulkAction::make(),
                    ]),

                ]);
        // return TransaksisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTransaksis::route('/'),
            'create' => CreateTransaksi::route('/create'),
            'view' => ViewTransaksi::route('/{record}'),
            'edit' => EditTransaksi::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount('items');
    }
}
