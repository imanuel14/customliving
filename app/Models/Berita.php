<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    protected $fillable = ['judul', 'caption', 'gambar', 'tanggal'];
    protected $casts = ['tanggal' => 'date'];

    public function getGambarUrlAttribute(): ?string
    {
        return gambar_url($this->gambar);
    }
}