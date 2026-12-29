<?php

namespace App\Filament\Resources\TickerProduks\Pages;

use App\Filament\Resources\TickerProduks\TickerProdukResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTickerProduk extends EditRecord
{
    protected static string $resource = TickerProdukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
