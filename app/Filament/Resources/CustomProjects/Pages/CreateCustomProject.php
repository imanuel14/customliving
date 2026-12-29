<?php

namespace App\Filament\Resources\CustomProjects\Pages;

use App\Filament\Resources\CustomProjects\CustomProjectResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomProject extends CreateRecord
{
    protected static string $resource = CustomProjectResource::class;
}
