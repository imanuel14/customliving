<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Latest News')
                    ->columns(2)
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul')
                            ->required()
                            ->maxLength(160)
                            ->columnSpanFull(),

                        TextInput::make('caption')
                            ->label('Caption pada foto')
                            ->required()
                            ->maxLength(160)
                            ->columnSpanFull(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal publikasi')
                            ->default(today())
                            ->required(),

                        FileUpload::make('gambar')
                            ->label('Foto berita')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('berita')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeMode('cover')
                            ->imageResizeTargetWidth('1200')
                            ->imageResizeTargetHeight('675')
                            ->maxSize(4096)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->helperText('JPG, PNG, atau WebP, maksimal 4 MB. Foto dipotong ke rasio 16:9.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
