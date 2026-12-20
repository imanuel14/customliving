<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\HasMany;
=======
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4

class Kategori extends Model
{
    protected $table = 'kategori';
    public $timestamps = false;
    protected $fillable = ['nama', 'slug', 'urutan'];
<<<<<<< HEAD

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
=======
    public function produk() { return $this->hasMany(Produk::class, 'id_kategori'); }
}
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
