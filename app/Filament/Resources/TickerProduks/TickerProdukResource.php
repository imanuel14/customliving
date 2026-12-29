<?php

namespace App\Filament\Resources\TickerProduks;

use App\Filament\Resources\TickerProduks\Pages\CreateTickerProduk;
use App\Filament\Resources\TickerProduks\Pages\EditTickerProduk;
use App\Filament\Resources\TickerProduks\Pages\ListTickerProduks;
use App\Filament\Resources\TickerProduks\Schemas\TickerProdukForm;
use App\Filament\Resources\TickerProduks\Tables\TickerProduksTable;
use App\Models\TickerProduk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TickerProdukResource extends Resource
{
    protected static ?string $model = TickerProduk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'Item ticker';

    protected static ?string $pluralModelLabel = 'Produk ticker';

    protected static ?string $navigationLabel = 'Ticker Beranda';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return TickerProdukForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TickerProduksTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('produk');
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
            'index' => ListTickerProduks::route('/'),
            'create' => CreateTickerProduk::route('/create'),
            'edit' => EditTickerProduk::route('/{record}/edit'),
        ];
    }
}
