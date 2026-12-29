<?php

namespace App\Filament\Resources\SlideHeroes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SlideHeroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Konten hero')
                ->columns(2)
                ->schema([
                    FileUpload::make('gambar')
                        ->label('Gambar hero')
                        ->image()
                        ->disk('public')
                        ->directory('hero')
                        ->visibility('public')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(4096)
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->helperText('Disarankan 2560 × 1024 px (rasio 2.5:1), maksimal 4 MB. Di ponsel sisi foto bisa terpotong; letakkan objek utama di area tengah.')
                        ->columnSpanFull(),

                    TextInput::make('alt')
                        ->label('Teks alternatif')
                        ->maxLength(160)
                        ->helperText('Deskripsikan gambar untuk pembaca layar. Kosongkan jika gambar dekoratif.')
                        ->columnSpanFull(),

                    TextInput::make('urutan')
                        ->label('Urutan tampil')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(65535)
                        ->default(0)
                        ->required()
                        ->helperText('Angka lebih kecil tampil lebih dahulu. Urutan juga bisa diubah dari daftar.'),

                    Toggle::make('aktif')
                        ->label('Tampilkan di beranda')
                        ->default(true)
                        ->helperText('Slide nonaktif tidak akan muncul pada hero beranda.'),
                ]),
        ]);
    }
}
