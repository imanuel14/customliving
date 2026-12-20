<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';
    public $timestamps = false;
    protected $fillable = ['nama', 'slug', 'urutan'];

    protected static function booted(): void
    {
        // Pengaman: kategori yang masih punya produk tidak boleh dihapus
        static::deleting(function (Kategori $kategori) {
            if ($kategori->produk()->exists()) {
                throw new \RuntimeException('Kategori masih memiliki produk dan tidak boleh dihapus.');
            }
        });
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}