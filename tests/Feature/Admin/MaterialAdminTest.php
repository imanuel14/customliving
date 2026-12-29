<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Materials\Pages\CreateMaterial;
use App\Filament\Resources\Produks\Pages\CreateProduk;
use App\Models\Kategori;
use App\Models\Material;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MaterialAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_halaman_material_bisa_dibuka(): void
    {
        $this->get('/admin/materials')->assertOk();
        $this->get('/admin/materials/create')->assertOk();
    }

    public function test_material_baru_bisa_dibuat(): void
    {
        Livewire::test(CreateMaterial::class)
            ->fillForm([
                'nama' => 'Marmer',
                'slug' => 'marmer',
                'category' => 'stone',
                'deskripsi' => 'A considered natural stone.',
                'finishes' => [[
                    'name' => 'Honed',
                    'color' => '#b9aa96',
                    'feel' => 'Soft, matte surface.',
                    'applications' => 'Tables and wall details.',
                ]],
                'characteristics' => [['label' => 'Surface', 'value' => 'Natural variation']],
                'care_notes' => 'Wipe clean with a soft cloth.',
                'urutan' => 5,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $material = Material::where('slug', 'marmer')->firstOrFail();
        $this->assertSame('stone', $material->category);
        $this->assertSame('Honed', $material->finishes[0]['name']);
        $this->assertSame('Natural variation', $material->characteristics[0]['value']);
    }

    public function test_slug_material_harus_unik(): void
    {
        Livewire::test(CreateMaterial::class)
            ->fillForm(['nama' => 'Travertine Dua', 'slug' => 'travertine', 'urutan' => 9])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_produk_baru_bisa_diberi_material(): void
    {
        $kategori = Kategori::where('slug', 'dining-room')->first();
        $teak = Material::where('slug', 'solid-teak')->first();

        Livewire::test(CreateProduk::class)
            ->fillForm([
                'nama' => 'Meja Material',
                'id_kategori' => $kategori->id,
                'status' => 'ready',
                'bahan' => 'Solid Teak',
                'dimensi' => '100 × 50 × 40 cm',
                'material' => [$teak->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $produk = Produk::where('nama', 'Meja Material')->first();

        $this->assertDatabaseHas('produk_material', [
            'id_produk' => $produk->id,
            'id_material' => $teak->id,
        ]);
    }
}
