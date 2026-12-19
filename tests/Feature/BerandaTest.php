<?php

namespace Tests\Feature;

use Database\Seeders\CustomLivingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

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
    }
}