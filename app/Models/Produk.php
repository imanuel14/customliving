<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk_furniture';
    protected $fillable = ['id', 'id_kategori', 'nama', 'bahan', 'dimensi', 'harga', 'status'];

    public function kategori() { return $this->belongsTo(Kategori::class, 'id_kategori'); }

    public function getGambarUrlAttribute(): string
    {
        return gambar_url($this->gambar, 'images/placeholder/produk.svg');
    }
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'ready' ? 'Ready Stock' : 'Pre-Order';
    }
    public function getWaLinkAttribute(): string
    {
        $pesan = "Halo Custom Living, saya tertarik dengan {$this->nama} (ID #{$this->id}).";
        return 'https://wa.me/' . config('customliving.whatsapp') . '?text=' . rawurlencode($pesan);
    }
}
