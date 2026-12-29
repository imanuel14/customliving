<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    protected $table = 'berita';

    protected $fillable = ['judul', 'caption', 'gambar', 'tanggal'];

    protected $casts = ['tanggal' => 'date'];

    protected static function booted(): void
    {
        static::deleting(function (Berita $berita): void {
            if (str_starts_with($berita->gambar, 'berita/')) {
                Storage::disk('public')->delete($berita->gambar);
            }
        });
    }

    public function getGambarUrlAttribute(): ?string
    {
        return gambar_url($this->gambar);
    }
}
