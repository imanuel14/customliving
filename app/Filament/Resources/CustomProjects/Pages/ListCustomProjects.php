<?php

namespace App\Filament\Resources\CustomProjects\Pages;

use App\Filament\Resources\CustomProjects\CustomProjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCustomProjects extends ListRecords
{
    protected static string $resource = CustomProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
