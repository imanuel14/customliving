<?php

namespace Tests\Feature;

use App\Models\Produk;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_product_cards_open_product_details_instead_of_whatsapp(): void
    {
        $produk = Produk::findOrFail(101);

        $this->get(route('collection'))
            ->assertOk()
            ->assertSee('href="'.route('products.show', $produk).'"', false)
            ->assertDontSee(e($produk->wa_link), false);
    }

    public function test_product_detail_displays_product_information_and_whatsapp_action(): void
    {
        $produk = Produk::with('kategori')->findOrFail(104);

        $this->get(route('products.show', $produk))
            ->assertOk()
            ->assertViewIs('products.show')
            ->assertSee($produk->nama)
            ->assertSee($produk->kategori->nama)
            ->assertSee($produk->status_label)
            ->assertSee($produk->bahan)
            ->assertSee($produk->dimensi)
            ->assertSee('Ask about this piece on WhatsApp')
            ->assertSee('href="'.e($produk->wa_link).'"', false);
    }

    public function test_unknown_product_detail_returns_not_found(): void
    {
        $this->get(route('products.show', 99999))->assertNotFound();
    }
}
