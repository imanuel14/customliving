<?php

namespace App\Filament\Resources\CustomProjects\Pages;

use App\Filament\Resources\CustomProjects\CustomProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCustomProject extends EditRecord
{
    protected static string $resource = CustomProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
