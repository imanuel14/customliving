<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Material')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama material')
                            ->required()
                            ->maxLength(60)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, $set, string $operation): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(60)
                            ->alphaDash()
                            ->unique(ignoreRecord: true),
                        Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'wood' => 'Wood',
                                'metal' => 'Metal',
                                'stone' => 'Stone',
                                'resin' => 'Resin',
                                'cement' => 'Cement',
                                'mixed-materials' => 'Mixed Materials',
                            ])
                            ->required()
                            ->default('mixed-materials'),
                        TextInput::make('urutan')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(255)
                            ->default(0),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi material')
                            ->rows(4)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        FileUpload::make('gambar')
                            ->label('Foto tekstur')
                            ->image()
                            ->disk('public')
                            ->directory('materials')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->maxSize(4096)
                            ->helperText('Foto close-up material, JPG/PNG/WebP hingga 4 MB.')
                            ->columnSpanFull(),
                    ]),
                Section::make('Finishes & tones')
                    ->schema([
                        Repeater::make('finishes')
                            ->label('Pilihan finish')
                            ->schema([
                                TextInput::make('name')->label('Nama finish')->required()->maxLength(80),
                                ColorPicker::make('color')->label('Warna contoh')->required(),
                                Textarea::make('feel')->label('Surface feel')->rows(2)->required()->maxLength(240),
                                Textarea::make('applications')->label('Recommended applications')->rows(2)->required()->maxLength(240),
                            ])
                            ->columns(2)
                            ->maxItems(12)
                            ->maxItemsForProcessing(20)
                            ->defaultItems(0)
                            ->columnSpanFull(),
                        Repeater::make('characteristics')
                            ->label('Karakteristik material')
                            ->schema([
                                TextInput::make('label')->label('Karakteristik')->required()->maxLength(80),
                                TextInput::make('value')->label('Nilai / catatan')->required()->maxLength(180),
                            ])
                            ->columns(2)
                            ->maxItems(12)
                            ->maxItemsForProcessing(20)
                            ->defaultItems(0)
                            ->columnSpanFull(),
                        Textarea::make('care_notes')
                            ->label('Petunjuk perawatan')
                            ->rows(4)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        FileUpload::make('workshop_image')
                            ->label('Foto pengerjaan material')
                            ->image()
                            ->disk('public')
                            ->directory('materials/workshop')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(4096)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
