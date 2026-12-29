<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestContactMessages extends TableWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ContactMessage::query()->latest('created_at')
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pengirim')
                    ->searchable()
                    ->weight('medium'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('subject')
                    ->label('Subjek')
                    ->limit(40)
                    ->wrap(),

                TextColumn::make('read_at')
                    ->label('Status')
                    ->state(fn (ContactMessage $record): string =>
                        $record->read_at === null
                            ? 'Belum dibaca'
                            : 'Sudah dibaca'
                    )
                    ->badge()
                    ->color(fn (string $state): string =>
                        $state === 'Belum dibaca'
                            ? 'warning'
                            : 'success'
                    ),

                TextColumn::make('created_at')
                    ->label('Tanggal Masuk')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5])
            ->recordUrl(
                fn (ContactMessage $record): string =>
                    ContactMessageResource::getUrl('index')
            )
            ->emptyStateHeading('Belum ada pesan masuk')
            ->emptyStateDescription(
                'Pesan dari pengunjung website akan muncul di sini.'
            );
    }

    protected function getTableHeading(): string
    {
        return 'Pesan Terbaru';
    }
}
