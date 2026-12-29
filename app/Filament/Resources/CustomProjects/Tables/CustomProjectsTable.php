<?php

namespace App\Filament\Resources\CustomProjects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar_sampul')->label('Foto')->disk('public'),
                TextColumn::make('judul')->label('Judul')->searchable()->sortable(),
                TextColumn::make('slug')->label('Slug')->copyable(),
                TextColumn::make('aktif')->label('Status')->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Tampil' : 'Disembunyikan')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('urutan')->label('Urutan')->sortable(),
            ])
            ->defaultSort('urutan')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('urutan')
            ->emptyStateHeading('Belum ada proyek custom');
    }
}
