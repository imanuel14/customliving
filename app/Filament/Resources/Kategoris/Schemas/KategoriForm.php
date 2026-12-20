<?php

namespace App\Filament\Resources\Kategoris\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class KategoriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama')
                ->label('Nama kategori')
                ->required()
                ->maxLength(60)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, $set, string $operation) {
                    // Slug otomatis hanya saat membuat baru. Saat edit dibiarkan,
                    // supaya tautan ?kategori=... yang sudah beredar tidak mati.
                    if ($operation === 'create') {
                        $set('slug', Str::slug((string) $state));
                    }
                }),

            TextInput::make('slug')
                ->required()
                ->maxLength(60)
                ->alphaDash()
                ->unique(ignoreRecord: true)
                ->helperText('Dipakai di tautan filter, mis. ?kategori=living-room. Mengubahnya mematikan tautan lama.'),

            TextInput::make('urutan')
                ->numeric()
                ->minValue(0)
                ->maxValue(255)
                ->default(0)
                ->helperText('Angka kecil tampil lebih dulu. Bisa juga digeser langsung di daftar.'),
        ]);
    }
}