<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable()->copyable(),
                TextColumn::make('peran')->label('Peran')->badge(),
                IconColumn::make('aktif')->label('Aktif')->boolean(),
                TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('aktif')
                    ->label('Status akun')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
                // Tidak bisa menghapus diri sendiri atau admin aktif terakhir
                DeleteAction::make()
                    ->hidden(fn ($record) => $record->getKey() === auth()->id() || $record->adalahAdminTerakhir()),
            ])
            ->emptyStateHeading('Belum ada akun');
    }
}