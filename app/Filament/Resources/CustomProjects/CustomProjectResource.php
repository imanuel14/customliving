<?php

namespace App\Filament\Resources\CustomProjects;

use App\Filament\Resources\CustomProjects\Pages\CreateCustomProject;
use App\Filament\Resources\CustomProjects\Pages\EditCustomProject;
use App\Filament\Resources\CustomProjects\Pages\ListCustomProjects;
use App\Filament\Resources\CustomProjects\Schemas\CustomProjectForm;
use App\Filament\Resources\CustomProjects\Tables\CustomProjectsTable;
use App\Models\CustomProject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CustomProjectResource extends Resource
{
    protected static ?string $model = CustomProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'Proyek custom';

    protected static ?string $pluralModelLabel = 'Proyek custom';

    protected static ?string $navigationLabel = 'Proyek custom';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return CustomProjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomProjectsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomProjects::route('/'),
            'create' => CreateCustomProject::route('/create'),
            'edit' => EditCustomProject::route('/{record}/edit'),
        ];
    }
}
