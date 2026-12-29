<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TickerProduk extends Model
{
    protected $table = 'ticker_produk';

    protected $fillable = ['id_produk', 'urutan', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
