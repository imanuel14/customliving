<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    public $timestamps = false;
    protected $fillable = ['nama', 'slug', 'urutan'];
    public function produk() { return $this->hasMany(Produk::class, 'id_kategori'); }
}
