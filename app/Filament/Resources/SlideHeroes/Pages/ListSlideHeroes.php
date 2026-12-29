<?php

namespace App\Filament\Resources\SlideHeroes\Pages;

use App\Filament\Resources\SlideHeroes\SlideHeroResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSlideHeroes extends ListRecords
{
    protected static string $resource = SlideHeroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah slide'),
        ];
    }
}
