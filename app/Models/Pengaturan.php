<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $fillable = ['key', 'value'];

    protected static function booted(): void
    {
        // Setiap simpan atau hapus lewat Eloquent, cache teks ikut dihapus
        static::saved(fn () => static::hapusCache());
        static::deleted(fn () => static::hapusCache());
    }

    public static function hapusCache(): void
    {
        Cache::forget('pengaturan');
        app()->forgetInstance('cl.pengaturan');
    }
}