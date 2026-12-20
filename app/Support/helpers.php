<?php

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Cache;

if (! function_exists('pengaturan')) {
    /** Ambil teks dari database; jika kosong, pakai teks bawaan di config. */
    function pengaturan(string $key, mixed $default = null): mixed
    {
        $semua  = Cache::rememberForever('pengaturan', fn () => Pengaturan::pluck('value', 'key')->all());
        $bawaan = config("customliving.teks.$key", $default);
        $nilai  = $semua[$key] ?? null;

        if ($nilai === null || $nilai === '') {
            return $bawaan;
        }
        if (is_array($bawaan)) {           // nilai berbentuk daftar (mis. statistik) disimpan sebagai JSON
            return json_decode($nilai, true) ?: $bawaan;
        }
        return $nilai;
    }
}

if (! function_exists('gambar_url')) {
    /** "images/..." = file statis di public/, selain itu = unggahan admin di storage. */
    function gambar_url(?string $path, ?string $cadangan = null): ?string
    {
        if (! $path) {
            return $cadangan ? asset($cadangan) : null;
        }
        return str_starts_with($path, 'images/') ? asset($path) : asset('storage/' . $path);
    }
}

if (! function_exists('wa_link')) {
    function wa_link(string $pesan = ''): string
    {
        $nomor = preg_replace('/\D/', '', (string) pengaturan('whatsapp'));
        return 'https://wa.me/' . $nomor . ($pesan !== '' ? '?text=' . rawurlencode($pesan) : '');
    }
}
