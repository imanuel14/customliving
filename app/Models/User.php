<?php

namespace App\Models;

use App\Enums\Peran;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'peran', 'aktif'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'peran'             => Peran::class,
            'aktif'             => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Pengaman akhir: admin aktif terakhir tidak boleh dinonaktifkan atau dihapus
        static::updating(function (User $user) {
            $dulunyaAdminAktif = (bool) $user->getRawOriginal('aktif')
                && $user->getRawOriginal('peran') === Peran::Admin->value;

            if ($dulunyaAdminAktif && ! $user->adalahAdminAktif()) {
                static::pastikanAdaAdminLain($user);
            }
        });

        static::deleting(function (User $user) {
            if ($user->adalahAdminAktif()) {
                static::pastikanAdaAdminLain($user);
            }
        });
    }

    protected static function pastikanAdaAdminLain(User $user): void
    {
        if (! static::adminAktif()->whereKeyNot($user->getKey())->exists()) {
            throw new \RuntimeException('Harus selalu ada minimal satu admin aktif.');
        }
    }

    /** Hak masuk dashboard: hanya admin yang aktif. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->adalahAdminAktif();
    }

    /** Membaca peran tanpa error jika nilai di database tidak dikenal. */
    public function peranAman(): ?Peran
    {
        return Peran::tryFrom((string) ($this->attributes['peran'] ?? ''));
    }

    public function adalahAdminAktif(): bool
    {
        return $this->aktif === true && $this->peranAman() === Peran::Admin;
    }

    public function adalahAdminTerakhir(): bool
    {
        return $this->adalahAdminAktif()
            && ! static::adminAktif()->whereKeyNot($this->getKey())->exists();
    }

    public function scopeAdminAktif(Builder $query): Builder
    {
        return $query->where('aktif', true)->where('peran', Peran::Admin->value);
    }
}