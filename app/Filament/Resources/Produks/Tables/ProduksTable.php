<?php

namespace App\Filament\Resources\Produks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProduksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar_url')->label('Foto'),
                TextColumn::make('id')->label('ID')->sortable()->searchable(),
                TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
                TextColumn::make('kategori.nama')->label('Kategori')->sortable(),
                TextColumn::make('material.nama')->label('Material')->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === 'ready' ? 'Ready Stock' : 'Pre-Order')
                    ->color(fn ($state) => $state === 'ready' ? 'success' : 'warning'),
                TextColumn::make('dimensi')->label('Dimensi'),
                TextColumn::make('harga')
                    ->label('Harga')
                    ->formatStateUsing(fn ($state) => $state ? 'Rp '.number_format((float) $state, 0, ',', '.') : '—'),
            ])
            ->filters([
                SelectFilter::make('id_kategori')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama'),
                SelectFilter::make('material')
                    ->label('Material')
                    ->relationship('material', 'nama'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(['ready' => 'Ready Stock', 'preorder' => 'Pre-Order']),
            ])
            ->defaultSort('id')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada produk');
    }
}
