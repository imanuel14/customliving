<?php

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Cache;

if (! function_exists('pengaturan')) {
    /**
     * Ambil teks website: dari database bila ada, jika kosong pakai teks bawaan di config.
     * Daftar key yang sah ada di config('customliving.teks') dan docs/KONTRAK_DATA.md.
     */
    function pengaturan(string $key, mixed $default = null): mixed
    {
        $bawaan = config("customliving.teks.$key", $default);
        $nilai  = app('cl.pengaturan')[$key] ?? null;

        if ($nilai === null || $nilai === '') {
            return $bawaan;
        }

        // Key bertipe daftar (mis. about_stats) disimpan sebagai JSON di database
        if (is_array($bawaan)) {
            $daftar = json_decode($nilai, true);

            return is_array($daftar) && $daftar !== [] ? $daftar : $bawaan;
        }

        return $nilai;
    }
}

if (! function_exists('gambar_url')) {
    /**
     * URL gambar dari path yang tersimpan di database.
     *  - "images/..."  : file statis di public/ (placeholder, logo)
     *  - "http(s)://"  : dipakai apa adanya
     *  - lainnya       : unggahan admin di storage/app/public (lewat storage:link)
     * Jika path kosong, dipakai $cadangan (path statis) atau null.
     */
    function gambar_url(?string $path, ?string $cadangan = null): ?string
    {
        $path = $path === null ? '' : ltrim(trim($path), '/');

        if ($path === '') {
            return $cadangan ? asset($cadangan) : null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return str_starts_with($path, 'images/') ? asset($path) : asset('storage/' . $path);
    }
}

if (! function_exists('wa_link')) {
    /** Tautan WhatsApp ke nomor di pengaturan, dengan pesan opsional (otomatis di-encode). */
    function wa_link(string $pesan = ''): string
    {
        $nomor = preg_replace('/\D/', '', (string) pengaturan('whatsapp'));

        return 'https://wa.me/' . $nomor . ($pesan !== '' ? '?text=' . rawurlencode($pesan) : '');
    }
}