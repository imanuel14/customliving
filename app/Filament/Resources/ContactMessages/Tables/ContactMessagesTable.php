<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable()->copyable(),
                TextColumn::make('subject')->label('Subjek')->searchable(),
                TextColumn::make('message')->label('Pesan')->limit(80)->wrap(),
                TextColumn::make('read_at')
                    ->label('Status')
                    ->state(fn (ContactMessage $record): string => $record->read_at === null ? 'Belum dibaca' : 'Dibaca')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Belum dibaca' ? 'warning' : 'success'),
                TextColumn::make('created_at')->label('Diterima')->dateTime('d M Y, H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()->label('Lihat pesan'),
                Action::make('markAsRead')
                    ->label('Tandai dibaca')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (ContactMessage $record): bool => $record->read_at === null)
                    ->action(fn (ContactMessage $record) => $record->update(['read_at' => now()])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada pesan masuk');
    }
}
