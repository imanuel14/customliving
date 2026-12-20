<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;
=======
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4

class Produk extends Model
{
    protected $table = 'produk_furniture';
<<<<<<< HEAD
    protected $fillable = ['id', 'id_kategori', 'nama', 'bahan', 'dimensi', 'harga', 'status', 'gambar'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function getGambarUrlAttribute(): string
    {
        return gambar_url($this->gambar, 'images/placeholder/produk.svg');
    }

=======
    protected $fillable = ['id', 'id_kategori', 'nama', 'bahan', 'dimensi', 'harga', 'status'];

    public function kategori() { return $this->belongsTo(Kategori::class, 'id_kategori'); }

    public function getGambarUrlAttribute(): string
    {
        return asset("images/produk/{$this->id}.webp");
    }
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'ready' ? 'Ready Stock' : 'Pre-Order';
    }
<<<<<<< HEAD

    public function getWaLinkAttribute(): string
    {
        $pesan = str_replace(['{nama}', '{id}'], [$this->nama, $this->id], pengaturan('wa_pesan_produk'));

        return wa_link($pesan);
    }
}
=======
    public function getWaLinkAttribute(): string
    {
        $pesan = "Halo Custom Living, saya tertarik dengan {$this->nama} (ID #{$this->id}).";
        return 'https://wa.me/' . config('customliving.whatsapp') . '?text=' . rawurlencode($pesan);
    }
}
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
