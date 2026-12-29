<?php

namespace App\Filament\Resources\TickerProduks\Pages;

use App\Filament\Resources\TickerProduks\TickerProdukResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTickerProduks extends ListRecords
{
    protected static string $resource = TickerProdukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
