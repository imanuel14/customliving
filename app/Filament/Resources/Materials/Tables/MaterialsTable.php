<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaterialsTable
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
                DeleteAction::make()
                    ->modalDescription('Material ini akan dilepas dari semua produk yang memakainya. Produknya sendiri tidak terhapus.'),
            ])
            ->emptyStateHeading('Belum ada material');
    }
}
