<?php

namespace App\Filament\Resources\Kategoris\Pages;

use App\Filament\Resources\Kategoris\KategoriResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKategori extends EditRecord
{
    protected static string $resource = KategoriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Sembunyikan jika kategori masih punya produk (mencegah error pengaman di model)
            DeleteAction::make()
                ->hidden(fn () => $this->record->produk()->exists()),
        ];
    }
}