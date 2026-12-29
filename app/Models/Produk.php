<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    protected $table = 'produk_furniture';

    protected $fillable = ['id', 'id_kategori', 'nama', 'bahan', 'dimensi', 'harga', 'status', 'gambar'];

    protected static function booted(): void
    {
        // Hapus file unggahan dari storage saat produk dihapus.
        // Gambar statis di public/images/ (placeholder) tidak pernah disentuh.
        static::deleting(function (Produk $produk) {
            if ($produk->gambar && ! str_starts_with($produk->gambar, 'images/')) {
                Storage::disk('public')->delete($produk->gambar);
            }
        });
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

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
        $pesan = str_replace(['{nama}', '{id}'], [$this->nama, $this->id], pengaturan('wa_pesan_produk'));

        return wa_link($pesan);
    }

    public function material(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'produk_material', 'id_produk', 'id_material')
            ->orderBy('material.urutan');
    }
}
