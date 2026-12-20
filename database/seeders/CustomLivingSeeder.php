<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Berita;

class CustomLivingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $kat = [];
    foreach (['Living Room', 'Dining Room', 'Bedroom', 'Custom Made'] as $i => $nama) {
        $kat[$nama] = Kategori::create(['nama' => $nama, 'slug' => Str::slug($nama), 'urutan' => $i]);
    }

    $produk = [
        [101, 'Living Room', 'Kayana 3-Seater Teak Sofa',     'Solid Teak Frame & Natural Linen',     '210 × 85 × 78 cm',        'ready'],
        [102, 'Dining Room', 'Senja Solid Teak Dining Set',    'Grade-A Perhutani Teak (4 Chairs)',    '180 × 90 × 75 cm',        'ready'],
        [103, 'Bedroom',     'Teduh Minimalist Bedframe',      'Solid Teak & Woven Rattan Headboard',  '160 × 200 cm (Queen)',    'preorder'],
        [104, 'Custom Made', 'Nusantara Slatted Credenza',     'Solid Teak & Custom Fluted Doors',     '160 × 45 × 75 cm',        'preorder'],
        [105, 'Living Room', 'Aruna Rattan Lounge Chair',      'Solid Teak & Natural Cane Weave',      '68 × 74 × 76 cm',         'ready'],
        [106, 'Living Room', 'Loka Travertine Coffee Table',   'Honed Travertine Top & Teak Base',     'Diameter 85 × 38 cm',     'ready'],
    ];
    foreach ($produk as [$id, $k, $nama, $bahan, $dimensi, $status]) {
        Produk::create([
            'id' => $id, 'id_kategori' => $kat[$k]->id, 'nama' => $nama,
            'bahan' => $bahan, 'dimensi' => $dimensi, 'status' => $status,
        ]);
    }

    Berita::insert([
        ['judul' => 'Kemuning Tropical Villa — Semi-Outdoor Dining & Lounge Set',
         'caption' => 'Kemuning Tropical Villa — 14 Custom Solid Teak Pieces Delivered',
         'gambar' => 'villa.webp', 'tanggal' => '2026-11-12'],
        ['judul' => 'Ruang Teduh Coffee — Commercial Grade Stain-Resistant Finish',
         'caption' => 'Ruang Teduh Coffee — Batch Production of 28 Bistro Tables & Chairs',
         'gambar' => 'coffee.webp', 'tanggal' => '2026-10-21'],
        ['judul' => 'Kemang Showroom — Private Custom Consultations & New Swatches',
         'caption' => 'Kemang Showroom — Unveiling the 2026 Perhutani Teak Collection',
         'gambar' => 'showroom.webp', 'tanggal' => '2026-10-03'],
    ]);
}
}
