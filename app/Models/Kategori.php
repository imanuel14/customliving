<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';
    public $timestamps = false;
    protected $fillable = ['nama', 'slug', 'urutan'];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}