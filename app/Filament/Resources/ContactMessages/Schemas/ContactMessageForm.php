<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail pesan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Nama')->disabled(),
                        TextInput::make('email')->label('Email')->disabled(),
                        TextInput::make('subject')->label('Subjek')->disabled(),
                        TextInput::make('phone')->label('Telepon')->disabled(),
                        Textarea::make('message')
                            ->label('Pesan')
                            ->rows(8)
                            ->disabled()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
