<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\TickerProduks\Pages\CreateTickerProduk;
use App\Filament\Resources\TickerProduks\Pages\EditTickerProduk;
use App\Filament\Resources\TickerProduks\Pages\ListTickerProduks;
use App\Filament\Resources\TickerProduks\TickerProdukResource;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\TickerProduk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TickerProdukAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_ticker_management_pages(): void
    {
        $this->seedAndSignIn();

        $this->get(TickerProdukResource::getUrl('index'))->assertOk();
        $this->get(TickerProdukResource::getUrl('create'))->assertOk();
    }

    public function test_admin_can_add_catalog_product_to_ticker(): void
    {
        $this->seedAndSignIn();
        $produk = $this->createProduct('New ticker product');

        Livewire::test(CreateTickerProduk::class)
            ->fillForm([
                'id_produk' => $produk->id,
                'urutan' => 6,
                'aktif' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $tickerProduk = TickerProduk::where('id_produk', $produk->id)->firstOrFail();
        $this->assertModelExists($tickerProduk);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'data-product-id="'.$produk->id.'"'));
    }

    public function test_admin_can_change_ticker_item_order(): void
    {
        $this->seedAndSignIn();
        $tickerProduk = TickerProduk::where('id_produk', 106)->firstOrFail();

        Livewire::test(EditTickerProduk::class, ['record' => $tickerProduk->getRouteKey()])
            ->fillForm(['urutan' => 0])
            ->call('save')
            ->assertHasNoFormErrors();

        $response = $this->get('/')->assertOk();
        $this->assertSame(
            [101, 106],
            $response->viewData('produkBergerak')->take(2)->pluck('id')->all(),
        );
    }

    public function test_admin_can_hide_ticker_item_without_deleting_catalog_product(): void
    {
        $this->seedAndSignIn();
        $tickerProduk = TickerProduk::where('id_produk', 101)->firstOrFail();

        Livewire::test(EditTickerProduk::class, ['record' => $tickerProduk->getRouteKey()])
            ->fillForm(['aktif' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(false, $tickerProduk->fresh()->aktif);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kayana 3-Seater Teak Sofa')
            ->assertDontSee('data-product-id="101"', false);
    }

    public function test_ticker_rejects_a_product_that_is_already_listed(): void
    {
        $this->seedAndSignIn();

        Livewire::test(CreateTickerProduk::class)
            ->fillForm([
                'id_produk' => 101,
                'urutan' => 6,
                'aktif' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['id_produk' => 'unique']);

        $this->assertDatabaseCount('ticker_produk', 6);
    }

    public function test_admin_can_delete_ticker_item_without_deleting_catalog_product(): void
    {
        $this->seedAndSignIn();
        $tickerProduk = TickerProduk::where('id_produk', 101)->firstOrFail();
        $produk = Produk::findOrFail(101);

        Livewire::test(ListTickerProduks::class)
            ->callTableAction('delete', $tickerProduk)
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseMissing('ticker_produk', ['id' => $tickerProduk->id]);
        $this->assertModelExists($produk);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-product-id="101"', false);
    }

    private function seedAndSignIn(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    private function createProduct(string $name): Produk
    {
        return Produk::create([
            'id_kategori' => Kategori::where('slug', 'living-room')->firstOrFail()->id,
            'nama' => $name,
            'bahan' => 'Solid teak',
            'dimensi' => '100 × 50 × 40 cm',
            'status' => 'ready',
        ]);
    }
}
