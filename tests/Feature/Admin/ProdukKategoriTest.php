<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Kategoris\Pages\CreateKategori;
use App\Filament\Resources\Produks\Pages\CreateProduk;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProdukKategoriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function masuk(): void
    {
        $this->actingAs(User::factory()->create());
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin/produks')->assertRedirect();
        $this->get('/admin/kategoris')->assertRedirect();
    }

    public function test_halaman_admin_bisa_dibuka(): void
    {
        $this->masuk();

        foreach (['/admin/produks', '/admin/produks/create', '/admin/produks/101/edit',
                  '/admin/kategoris', '/admin/kategoris/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_produk_baru_bisa_dibuat(): void
    {
        $this->masuk();
        $kategori = Kategori::where('slug', 'dining-room')->first();

        Livewire::test(CreateProduk::class)
            ->fillForm([
                'nama'        => 'Meja Uji',
                'id_kategori' => $kategori->id,
                'status'      => 'preorder',
                'bahan'       => 'Solid Teak',
                'dimensi'     => '100 × 50 × 40 cm',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('produk_furniture', ['nama' => 'Meja Uji', 'status' => 'preorder']);
    }

    public function test_nama_produk_wajib_diisi(): void
    {
        $this->masuk();

        Livewire::test(CreateProduk::class)
            ->fillForm(['nama' => null])
            ->call('create')
            ->assertHasFormErrors(['nama' => 'required']);
    }

    public function test_slug_kategori_harus_unik(): void
    {
        $this->masuk();

        Livewire::test(CreateKategori::class)
            ->fillForm(['nama' => 'Outdoor', 'slug' => 'living-room', 'urutan' => 5])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_kategori_yang_masih_punya_produk_tidak_bisa_dihapus(): void
    {
        $this->expectException(\RuntimeException::class);

        Kategori::where('slug', 'living-room')->first()->delete();
    }

    public function test_hapus_produk_membersihkan_foto_unggahan(): void
{
    Storage::fake('public');
    Storage::disk('public')->put('produk/tes.jpg', 'isi');

    $produk = Produk::find(101);
    $produk->update(['gambar' => 'produk/tes.jpg']);

    // Gagal di sini = kolom "gambar" tidak ada di $fillable (penyebab A)
    $this->assertSame('produk/tes.jpg', $produk->fresh()->gambar);

    $produk->delete();

    // Gagal di sini = hook penghapus file di Produk::booted() tidak ada (penyebab B)
    Storage::disk('public')->assertMissing('produk/tes.jpg');
}
}