<?php

namespace App\Filament\Pages;

use App\Models\Pengaturan;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class TentangKami extends Page
{
    public ?array $data = [];

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedInformationCircle;

    protected static ?string $navigationLabel = 'About Us';

    protected static ?int $navigationSort = 8;

    protected static ?string $title = 'Konten About Us';

    protected string $view = 'filament.pages.tentang-kami';

    public function mount(): void
    {
        $this->form->fill([
            'about_eyebrow' => pengaturan('about_eyebrow'),
            'about_judul' => pengaturan('about_judul'),
            'about_paragraf' => pengaturan('about_paragraf'),
            'about_stats' => pengaturan('about_stats'),
            'about_cards' => pengaturan('about_cards'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengenalan About Us')
                    ->description('Atur eyebrow, judul, dan paragraf utama di beranda.')
                    ->schema([
                        TextInput::make('about_eyebrow')
                            ->label('Eyebrow')
                            ->required()
                            ->maxLength(100),
                        Textarea::make('about_judul')
                            ->label('Judul')
                            ->required()
                            ->maxLength(240)
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('about_paragraf')
                            ->label('Paragraf')
                            ->required()
                            ->rows(4)
                            ->maxLength(1200)
                            ->columnSpanFull(),
                    ]),
                Section::make('Statistik')
                    ->description('Tambah, edit, hapus, atau susun ulang statistik yang ditampilkan.')
                    ->schema([
                        Repeater::make('about_stats')
                            ->hiddenLabel()
                            ->schema([
                                TextInput::make('angka')
                                    ->label('Angka')
                                    ->required()
                                    ->maxLength(40),
                                TextInput::make('label')
                                    ->label('Label')
                                    ->required()
                                    ->maxLength(80),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->minItems(1)
                            ->maxItems(8)
                            ->maxItemsForProcessing(10)
                            ->columnSpanFull(),
                    ]),
                Section::make('Kartu About Us')
                    ->description('Atur judul, deskripsi, dan gambar setiap kartu. Maksimal 8 kartu.')
                    ->schema([
                        Repeater::make('about_cards')
                            ->hiddenLabel()
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul kartu')
                                    ->required()
                                    ->maxLength(80),
                                Textarea::make('description')
                                    ->label('Deskripsi')
                                    ->required()
                                    ->rows(3)
                                    ->maxLength(300)
                                    ->columnSpanFull(),
                                FileUpload::make('image')
                                    ->label('Gambar kartu')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('about/cards')
                                    ->visibility('public')
                                    ->preventFilePathTampering()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(4096)
                                    ->helperText('JPG, PNG, atau WebP, maksimal 4 MB.')
                                    ->columnSpanFull(),
                            ])
                            ->reorderable()
                            ->minItems(1)
                            ->maxItems(8)
                            ->maxItemsForProcessing(10)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $oldCards = json_decode((string) Pengaturan::query()->where('key', 'about_cards')->value('value'), true) ?? [];
        $newImagePaths = collect($data['about_cards'])
            ->pluck('image')
            ->filter(fn (mixed $path): bool => is_string($path))
            ->all();

        foreach ([
            'about_eyebrow',
            'about_judul',
            'about_paragraf',
        ] as $key) {
            Pengaturan::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key]],
            );
        }

        foreach (['about_stats', 'about_cards'] as $key) {
            Pengaturan::query()->updateOrCreate(
                ['key' => $key],
                ['value' => json_encode($data[$key], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)],
            );
        }

        $removedImagePaths = collect($oldCards)
            ->pluck('image')
            ->filter(fn (mixed $path): bool => is_string($path)
                && str_starts_with($path, 'about/cards/')
                && ! str_contains($path, '..')
                && ! in_array($path, $newImagePaths, true))
            ->all();

        Storage::disk('public')->delete($removedImagePaths);

        Notification::make()
            ->title('Konten About Us berhasil disimpan')
            ->success()
            ->send();
    }
}
