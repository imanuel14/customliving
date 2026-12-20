<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
<<<<<<< HEAD
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
=======
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
<<<<<<< HEAD
    public function canAccessPanel(Panel $panel): bool
    {
        // SEMENTARA: semua akun boleh masuk (tidak ada pendaftaran publik).
        // Diganti pada BE-07 menjadi pengecekan peran dan status aktif.
        return true;
    }
=======
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
}
