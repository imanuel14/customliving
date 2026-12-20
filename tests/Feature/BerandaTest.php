<?php

namespace Tests\Feature;

<<<<<<< HEAD
use Database\Seeders\DatabaseSeeder;
=======
use Database\Seeders\CustomLivingSeeder;
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

<<<<<<< HEAD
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
=======
    public function test_beranda_menampilkan_katalog(): void
    {
        $this->seed(CustomLivingSeeder::class);

        $this->get('/')->assertOk()->assertSee('Kayana 3-Seater Teak Sofa');
    }

    public function test_filter_kategori(): void
    {
        $this->seed(CustomLivingSeeder::class);

        $this->get('/?kategori=dining-room')
            ->assertOk()
            ->assertSee('Senja Solid Teak Dining Set')
            ->assertDontSee('Kayana 3-Seater Teak Sofa');
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
    }
}