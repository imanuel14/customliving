<?php

namespace Database\Seeders;

use App\Models\PoinKeunggulan;
use App\Models\SlideHero;
use Illuminate\Database\Seeder;

class KontenAwalSeeder extends Seeder
{
    public function run(): void
    {
        // Slide hero (placeholder; foto asli diunggah lewat dashboard admin)
        if (! SlideHero::exists()) {
            foreach ([1, 2, 3] as $i) {
                SlideHero::create([
                    'gambar' => "images/placeholder/hero-$i.svg",
                    'alt'    => "Custom Living interior $i",
                    'urutan' => $i,
                    'aktif'  => true,
                ]);
            }
        }

        // Tiga poin keunggulan di section About
        if (! PoinKeunggulan::exists()) {
            $poin = [
                ['Kiln-Dried Perhutani Teak', 'Grade-A solid teak seasoned to 10–12% moisture content to prevent warping across humid tropical climates.'],
                ['Bespoke Sizing & Finishes', 'Tailor dimensions, wood stains, and upholstery textiles directly with our Jepara workshop before production.'],
                ['5-Year Structural Warranty', 'Mortise-and-tenon joinery backed by a five-year structural guarantee and white-glove delivery across Java and Bali.'],
            ];

            foreach ($poin as $n => [$judul, $isi]) {
                PoinKeunggulan::create([
                    'judul'  => $judul,
                    'isi'    => $isi,
                    'urutan' => $n + 1,
                    'aktif'  => true,
                ]);
            }
        }
    }
}