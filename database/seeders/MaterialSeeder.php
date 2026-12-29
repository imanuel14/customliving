<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        if (Material::exists()) {
            return; // sudah terisi
        }

        $catalog = [
            ['name' => 'Solid Teak', 'category' => 'wood', 'description' => 'A warm, expressive grain used across crafted furniture and interior pieces.'],
            ['name' => 'Rattan & Cane', 'category' => 'mixed-materials', 'description' => 'A tactile natural weave that brings lightness and texture to considered forms.'],
            ['name' => 'Travertine', 'category' => 'stone', 'description' => 'A softly varied stone selected for its quiet tonal depth and natural character.'],
            ['name' => 'Natural Linen', 'category' => 'mixed-materials', 'description' => 'A relaxed, tactile textile chosen to bring softness and balance to a space.'],
        ];
        $material = [];
        foreach ($catalog as $i => $details) {
            $material[$details['name']] = Material::create([
                'nama' => $details['name'],
                'slug' => Str::slug($details['name']),
                'category' => $details['category'],
                'deskripsi' => $details['description'],
                'urutan' => $i + 1,
            ]);
        }

        // id produk => daftar material
        $peta = [
            101 => ['Solid Teak', 'Natural Linen'],
            102 => ['Solid Teak'],
            103 => ['Solid Teak', 'Rattan & Cane'],
            104 => ['Solid Teak'],
            105 => ['Solid Teak', 'Rattan & Cane'],
            106 => ['Travertine', 'Solid Teak'],
        ];

        foreach ($peta as $idProduk => $daftar) {
            Produk::find($idProduk)?->material()->syncWithoutDetaching(
                collect($daftar)->map(fn ($nama) => $material[$nama]->id)->all()
            );
        }
    }
}
