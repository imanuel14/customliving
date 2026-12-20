<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    protected $fillable = ['judul', 'caption', 'gambar', 'tanggal'];
    protected $casts = ['tanggal' => 'date'];
<<<<<<< HEAD

    public function getGambarUrlAttribute(): ?string
    {
        return gambar_url($this->gambar);
    }
=======
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
}