<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_beranda_mengirim_data_sesuai_kontrak(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewHasAll(['kategori', 'aktif', 'produk', 'berita', 'slides', 'poin']);
    }

    public function test_filter_kategori_menyaring_produk(): void
    {
        $respon = $this->get('/?kategori=dining-room')->assertOk();

        $this->assertSame(
            ['Senja Solid Teak Dining Set'],
            $respon->viewData('produk')->pluck('nama')->all()
        );
    }
}