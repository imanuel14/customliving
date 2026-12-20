<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlideHero extends Model
{
    protected $table = 'slide_hero';
    protected $fillable = ['gambar', 'alt', 'urutan', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];

    public function getGambarUrlAttribute(): ?string
    {
        return gambar_url($this->gambar);
    }
}