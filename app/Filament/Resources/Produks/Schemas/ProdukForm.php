<?php

namespace App\Filament\Resources\Produks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi produk')
                ->columns(2)
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama produk')
                        ->required()
                        ->maxLength(120)
                        ->columnSpanFull(),

                    Select::make('id_kategori')
                        ->label('Kategori')
                        ->relationship('kategori', 'nama')
                        ->required()
                        ->searchable()
                        ->preload(),

                    Select::make('status')
                        ->label('Status stok')
                        ->options(['ready' => 'Ready Stock', 'preorder' => 'Pre-Order'])
                        ->default('ready')
                        ->required(),

                    TextInput::make('bahan')
                        ->label('Bahan')
                        ->required()
                        ->maxLength(160)
                        ->placeholder('Solid Teak Frame & Natural Linen'),

                    TextInput::make('dimensi')
                        ->label('Dimensi')
                        ->required()
                        ->maxLength(80)
                        ->placeholder('210 × 85 × 78 cm'),

                    Select::make('material')
                        ->label('Material')
                        ->relationship('material', 'nama')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->helperText('Pilih satu atau lebih. Produk tetap tampil di Collection dan juga dikelompokkan di halaman Material.')
                        ->columnSpanFull(),

                    TextInput::make('harga')
                        ->label('Harga (opsional)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(9999999999)
                        ->prefix('Rp')
                        ->helperText('Disimpan di database, belum ditampilkan di website.'),
                ]),

            Section::make('Foto produk')
                ->schema([
                    FileUpload::make('gambar')
                        ->label('Foto')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('produk')
                        ->visibility('public')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->imageCropAspectRatio('4:3')
                        ->imageResizeMode('cover')
                        ->imageResizeTargetWidth('800')
                        ->imageResizeTargetHeight('600')
                        ->maxSize(2048)
                        ->helperText('JPG, PNG, atau WebP, maksimal 2 MB. Otomatis dipotong rasio 4:3. Jika kosong, tampil gambar placeholder.'),
                ]),
        ]);
    }
}
