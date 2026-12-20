<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoinKeunggulan extends Model
{
    protected $table = 'poin_keunggulan';
    protected $fillable = ['judul', 'isi', 'urutan', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];
}