<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Peran: string implements HasLabel, HasColor
{
    case Admin = 'admin';
    // Contoh nanti: case Editor = 'editor';  (lalu tambahkan juga di dua method di bawah)

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Admin => 'Admin',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Admin => 'warning',
        };
    }
}