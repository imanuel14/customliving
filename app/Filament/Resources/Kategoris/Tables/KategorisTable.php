<?php

namespace App\Filament\Resources\Kategoris\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KategorisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->label('Nama')->searchable(),
                TextColumn::make('slug')->label('Slug')->copyable(),
                TextColumn::make('produk_count')->counts('produk')->label('Jumlah produk')->badge(),
                TextColumn::make('urutan')->label('Urutan')->sortable(),
            ])
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->recordActions([
                EditAction::make(),
                // Tombol hapus disembunyikan jika kategori masih punya produk
                DeleteAction::make()
                    ->hidden(fn ($record) => $record->produk()->exists()),
            ])
            ->emptyStateHeading('Belum ada kategori');
    }
}