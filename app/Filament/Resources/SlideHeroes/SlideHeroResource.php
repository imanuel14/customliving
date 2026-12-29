<?php

namespace App\Filament\Resources\SlideHeroes;

use App\Filament\Resources\SlideHeroes\Pages\CreateSlideHero;
use App\Filament\Resources\SlideHeroes\Pages\EditSlideHero;
use App\Filament\Resources\SlideHeroes\Pages\ListSlideHeroes;
use App\Filament\Resources\SlideHeroes\Schemas\SlideHeroForm;
use App\Filament\Resources\SlideHeroes\Tables\SlideHeroesTable;
use App\Models\SlideHero;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SlideHeroResource extends Resource
{
    protected static ?string $model = SlideHero::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $modelLabel = 'Slide hero';

    protected static ?string $pluralModelLabel = 'Slide hero';

    protected static ?string $navigationLabel = 'Hero Beranda';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return SlideHeroForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SlideHeroesTable::configure($table);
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
            'index' => ListSlideHeroes::route('/'),
            'create' => CreateSlideHero::route('/create'),
            'edit' => EditSlideHero::route('/{record}/edit'),
        ];
    }
}
