<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SlideHero extends Model
{
    protected $table = 'slide_hero';

    protected $fillable = ['gambar', 'alt', 'urutan', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    protected static function booted(): void
    {
        static::deleting(function (SlideHero $slideHero): void {
            if (str_starts_with($slideHero->gambar, 'hero/')) {
                Storage::disk('public')->delete($slideHero->gambar);
            }
        });
    }

    public function getGambarUrlAttribute(): ?string
    {
        return gambar_url($this->gambar);
    }
}
