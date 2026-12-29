<?php

namespace App\Filament\Resources\CustomProjects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CustomProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi proyek')
                    ->columns(2)
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul proyek')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, $set, string $operation): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            })
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(140)
                            ->alphaDash()
                            ->unique(ignoreRecord: true),

                        TextInput::make('urutan')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(65535)
                            ->default(0)
                            ->required(),

                        Textarea::make('ringkasan')
                            ->label('Ringkasan')
                            ->required()
                            ->maxLength(240)
                            ->rows(3)
                            ->columnSpanFull(),

                        Select::make('category')
                            ->label('Kategori proyek')
                            ->options([
                                'residential' => 'Residential',
                                'hospitality' => 'Hospitality',
                                'villas' => 'Villas',
                                'custom-furniture' => 'Custom Furniture',
                            ])
                            ->nullable(),

                        TextInput::make('location')
                            ->label('Lokasi')
                            ->maxLength(120)
                            ->placeholder('Bali, Indonesia'),

                        TextInput::make('scope')
                            ->label('Scope')
                            ->maxLength(240)
                            ->placeholder('Bespoke furniture, lighting, and joinery')
                            ->columnSpanFull(),

                        Textarea::make('deskripsi')
                            ->label('Cerita proyek')
                            ->required()
                            ->rows(12)
                            ->columnSpanFull(),

                        Repeater::make('materials')
                            ->label('Material yang digunakan')
                            ->schema([
                                TextInput::make('name')->label('Nama material')->required()->maxLength(80),
                            ])
                            ->maxItems(12)
                            ->maxItemsForProcessing(20)
                            ->defaultItems(0)
                            ->columnSpanFull(),

                        Repeater::make('deliverables')
                            ->label('Bespoke deliverables')
                            ->schema([
                                TextInput::make('name')->label('Deliverable')->required()->maxLength(120),
                            ])
                            ->maxItems(20)
                            ->maxItemsForProcessing(30)
                            ->defaultItems(0)
                            ->columnSpanFull(),

                        Toggle::make('aktif')
                            ->label('Tampilkan di website')
                            ->default(true),
                    ]),

                Section::make('Foto proyek')
                    ->schema([
                        FileUpload::make('gambar_sampul')
                            ->label('Foto sampul')
                            ->image()
                            ->disk('public')
                            ->directory('custom-projects')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->maxSize(4096)
                            ->helperText('JPG, PNG, atau WebP, maksimal 4 MB. Disarankan rasio 16:9.')
                            ->columnSpanFull(),

                        FileUpload::make('galeri')
                            ->label('Galeri foto')
                            ->multiple()
                            ->image()
                            ->disk('public')
                            ->directory('custom-projects/gallery')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxFiles(12)
                            ->maxSize(4096)
                            ->reorderable()
                            ->panelLayout('grid')
                            ->helperText('Opsional, maksimal 12 foto.')
                            ->columnSpanFull(),

                        FileUpload::make('workshop_image')
                            ->label('Foto workshop / proses produksi')
                            ->image()
                            ->disk('public')
                            ->directory('custom-projects/workshop')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(4096)
                            ->columnSpanFull(),

                        Repeater::make('pieces')
                            ->label('Pieces crafted for this project')
                            ->schema([
                                TextInput::make('title')->label('Nama piece')->required()->maxLength(120),
                                TextInput::make('dimensions')->label('Dimensi')->maxLength(120),
                                TextInput::make('finish')->label('Finish')->maxLength(120),
                                FileUpload::make('image')
                                    ->label('Foto piece')
                                    ->image()
                                    ->disk('public')
                                    ->directory('custom-projects/pieces')
                                    ->visibility('public')
                                    ->preventFilePathTampering()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(4096)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->maxItems(12)
                            ->maxItemsForProcessing(20)
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
