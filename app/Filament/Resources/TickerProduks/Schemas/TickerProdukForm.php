<?php

namespace App\Filament\Resources\TickerProduks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TickerProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Produk ticker beranda')
                    ->columns(2)
                    ->schema([
                        Select::make('id_produk')
                            ->label('Produk katalog')
                            ->relationship('produk', 'nama')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->searchable()
                            ->preload()
                            ->helperText('Pilih produk yang sudah terdaftar di menu Produk.')
                            ->columnSpanFull(),

                        TextInput::make('urutan')
                            ->label('Urutan tampil')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(65535)
                            ->default(0)
                            ->required()
                            ->helperText('Angka lebih kecil tampil lebih dahulu.'),

                        Toggle::make('aktif')
                            ->label('Tampilkan di ticker')
                            ->default(true),
                    ]),
            ]);
    }
}
