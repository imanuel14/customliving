<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Peran;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data akun')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nama')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    TextInput::make('password')
                        ->label('Kata sandi')
                        ->password()
                        ->revealable()
                        ->required(fn (string $operation) => $operation === 'create')
                        ->rule(Password::min(10)->letters()->numbers())
                        ->confirmed()
                        ->dehydrated(fn ($state) => filled($state))
                        ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                        ->helperText('Minimal 10 karakter, kombinasi huruf dan angka. Saat mengedit, kosongkan jika tidak ingin menggantinya.'),

                    TextInput::make('password_confirmation')
                        ->label('Ulangi kata sandi')
                        ->password()
                        ->revealable()
                        ->requiredWith('password')
                        ->dehydrated(false),
                ]),

            Section::make('Peran dan status')
                ->columns(2)
                ->schema([
                    Select::make('peran')
                        ->label('Peran')
                        ->options(Peran::class)
                        ->default('admin')
                        ->required()
                        ->disabled(fn ($record) => $record?->getKey() === auth()->id())
                        ->dehydrated(fn ($record) => $record?->getKey() !== auth()->id()),

                    Toggle::make('aktif')
                        ->label('Akun aktif')
                        ->default(true)
                        ->disabled(fn ($record) => $record?->getKey() === auth()->id())
                        ->dehydrated(fn ($record) => $record?->getKey() !== auth()->id())
                        ->helperText('Akun nonaktif tidak bisa masuk dashboard. Pada akun Anda sendiri, pengaturan ini dikunci.'),
                ]),
        ]);
    }
}