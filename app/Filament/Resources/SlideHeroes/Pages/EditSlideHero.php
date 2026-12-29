<?php

namespace App\Filament\Resources\SlideHeroes\Pages;

use App\Filament\Resources\SlideHeroes\SlideHeroResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSlideHero extends EditRecord
{
    protected static string $resource = SlideHeroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
