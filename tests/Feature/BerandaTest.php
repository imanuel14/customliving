<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Pengaturan;
use App\Models\SlideHero;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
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
            ->assertViewHasAll([
                'kategori',
                'aktif',
                'produk',
                'berita',
                'slides',
                'aboutCards',
                'material',
                'materialAktif',
                'tampilkanMaterial',
            ]);
    }

    public function test_tanpa_parameter_material_baris_material_tersembunyi(): void
    {
        $respon = $this->get('/')->assertOk();

        $this->assertFalse($respon->viewData('tampilkanMaterial'));
        $this->assertNull($respon->viewData('materialAktif'));
        $this->assertCount(6, $respon->viewData('produk'));
    }

    public function test_menu_material_menggunakan_tab_katalog_utama_tanpa_baris_filter_kedua(): void
    {
        $respon = $this->get('/?material=semua')->assertOk()
            ->assertSee('>Material</a>', false)
            ->assertDontSee('aria-label="Filter material"', false)
            ->assertDontSee('All Materials');

        $this->assertTrue($respon->viewData('tampilkanMaterial'));
        $this->assertNull($respon->viewData('materialAktif'));
        $this->assertCount(6, $respon->viewData('produk'));
        $this->assertCount(4, $respon->viewData('material'));
    }

    public function test_filter_material_menyaring_produk(): void
    {
        $idProduk = fn (string $slug) => $this->get("/?material=$slug")
            ->viewData('produk')->pluck('id')->sort()->values()->all();

        $this->assertSame([106], $idProduk('travertine'));
        $this->assertSame([103, 105], $idProduk('rattan-cane'));
        $this->assertSame([101], $idProduk('natural-linen'));
    }

    public function test_filter_kategori_dan_material_bisa_digabung(): void
    {
        $respon = $this->get('/?kategori=living-room&material=rattan-cane')->assertOk();

        $this->assertSame([105], $respon->viewData('produk')->pluck('id')->all());
    }

    public function test_material_tidak_dikenal_atau_array_tidak_menyebabkan_error(): void
    {
        $respon = $this->get('/?material=tidak-ada')->assertOk();
        $this->assertCount(0, $respon->viewData('produk'));
        $this->assertTrue($respon->viewData('tampilkanMaterial'));

        $respon = $this->get('/?material[]=x')->assertOk();
        $this->assertFalse($respon->viewData('tampilkanMaterial'));
        $this->assertCount(6, $respon->viewData('produk'));
    }

    public function test_tab_material_tidak_menampilkan_filter_material_kedua(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('aria-label="Filter material"', false);

        $this->get('/?material=semua')->assertOk()
            ->assertDontSee('aria-label="Filter material"', false)
            ->assertDontSee('All Materials')
            ->assertSee('>Material</a>', false);
    }

    public function test_filter_tanpa_hasil_menampilkan_pesan_dan_tombol_reset(): void
    {
        $this->get('/?material=tidak-ada')->assertOk()
            ->assertSee('No products match this filter yet.')
            ->assertSee('Reset filter');
    }

    public function test_katalog_memakai_slider_dan_label_view_mengikuti_menu(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('data-slider', false)
            ->assertSee('View: Collection');

        $this->get('/?kategori=custom-made')->assertOk()
            ->assertSee('View: Custom Project')
            ->assertSee('Nusantara Slatted Credenza');

        $this->get('/?material=travertine')->assertOk()
            ->assertSee('View: Material · Travertine')
            ->assertSee('Loka Travertine Coffee Table');
    }

    public function test_filter_kosong_tidak_menampilkan_slider(): void
    {
        $this->get('/?material=tidak-ada')->assertOk()
            ->assertDontSee('data-slider', false)
            ->assertSee('No products match this filter yet.');
    }

    public function test_setiap_kartu_produk_ada_di_dalam_slider(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(6, substr_count($html, 'class="slide-card"'));
    }

    public function test_strip_produk_bergerak_memuat_semua_produk_meskipun_katalog_difilter(): void
    {
        $response = $this->get('/?kategori=custom-made')->assertOk();
        $produkBergerak = $response->viewData('produkBergerak');
        $html = $response->getContent();

        $this->assertCount(6, $produkBergerak);
        $this->assertStringContainsString('aria-label="Featured products"', $html);

        foreach ($produkBergerak as $produk) {
            $this->assertSame(1, substr_count($html, 'data-product-id="'.$produk->id.'"'));
        }

        $this->assertLessThan(strpos($html, 'class="news"'), strpos($html, 'class="product-ticker"'));
    }

    private function chipAktif(string $html, string $label): bool
    {
        return (bool) preg_match('/class="chip is-active"[^>]*>'.preg_quote($label, '/').'</', $html);
    }

    public function test_baris_filter_berisi_tiga_chip_dan_tanpa_chip_ruangan(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('>Custom Project</a>', $html);
        $this->assertStringContainsString('>Collection</a>', $html);
        $this->assertStringContainsString('>Material</a>', $html);

        // Chip per ruangan sudah diganti
        $this->assertStringNotContainsString('kategori=living-room', $html);
        $this->assertStringNotContainsString('kategori=dining-room', $html);
        $this->assertStringNotContainsString('kategori=bedroom', $html);
    }

    public function test_header_homepage_tidak_menampilkan_cta_pojok_kanan(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('class="header__cta"', $html);
    }

    public function test_chip_aktif_mengikuti_tampilan_yang_dipilih(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertTrue($this->chipAktif($html, 'Collection'));
        $this->assertFalse($this->chipAktif($html, 'Custom Project'));
        $this->assertFalse($this->chipAktif($html, 'Material'));

        $html = $this->get('/?kategori=custom-made')->assertOk()->getContent();
        $this->assertTrue($this->chipAktif($html, 'Custom Project'));
        $this->assertFalse($this->chipAktif($html, 'Collection'));

        $html = $this->get('/?material=travertine')->assertOk()->getContent();
        $this->assertTrue($this->chipAktif($html, 'Material'));
        $this->assertFalse($this->chipAktif($html, 'Travertine'));
        $this->assertFalse($this->chipAktif($html, 'Collection'));
    }

    public function test_chip_material_tidak_membawa_filter_kategori(): void
    {
        $html = $this->get('/?kategori=custom-made&material=semua')->assertOk()->getContent();

        $this->assertStringNotContainsString('kategori=custom-made&amp;material', $html);
    }

    public function test_tautan_kategori_lama_tetap_berfungsi_tanpa_chip_aktif(): void
    {
        $respon = $this->get('/?kategori=living-room')->assertOk()
            ->assertSee('View: Living Room');

        $html = $respon->getContent();
        $this->assertFalse($this->chipAktif($html, 'Collection'));
        $this->assertFalse($this->chipAktif($html, 'Custom Project'));
        $this->assertFalse($this->chipAktif($html, 'Material'));
    }

    private function bagianHero(string $html): string
    {
        preg_match('/<section id="home".*?<\/section>/s', $html, $m);

        return $m[0] ?? '';
    }

    public function test_hero_menampilkan_semua_slide_dengan_kontrol(): void
    {
        $hero = $this->bagianHero($this->get('/')->assertOk()->getContent());

        $this->assertNotSame('', $hero);
        $this->assertSame(3, substr_count($hero, 'data-hero-slide'));
        $this->assertSame(3, substr_count($hero, 'data-hero-dot'));
        $this->assertStringContainsString('data-hero-prev', $hero);
        $this->assertStringContainsString('data-hero-next', $hero);
        $this->assertStringNotContainsString('data-hero-toggle', $hero);
    }

    public function test_hanya_slide_pertama_yang_prioritas_dan_sisanya_lazy(): void
    {
        $hero = $this->bagianHero($this->get('/')->assertOk()->getContent());

        $this->assertSame(1, substr_count($hero, 'fetchpriority="high"'));
        $this->assertSame(2, substr_count($hero, 'loading="lazy"'));
    }

    public function test_satu_slide_tanpa_kontrol(): void
    {
        SlideHero::where('id', '>', SlideHero::orderBy('id')->first()->id)->delete();

        $hero = $this->bagianHero($this->get('/')->assertOk()->getContent());

        $this->assertSame(1, substr_count($hero, 'data-hero-slide'));
        $this->assertStringNotContainsString('data-hero-prev', $hero);
        $this->assertStringNotContainsString('data-hero-dot', $hero);
        $this->assertStringNotContainsString('data-hero-toggle', $hero);
    }

    public function test_tanpa_slide_section_hero_tidak_tampil(): void
    {
        SlideHero::query()->delete();

        $this->get('/')->assertOk()->assertDontSee('data-hero', false);
    }

    public function test_about_menampilkan_empat_kartu_kategori_dengan_foto(): void
    {
        $html = $this->get('/')->assertOk()
            ->assertSee('Furniture')
            ->assertSee('Lighting')
            ->assertSee('Artwork')
            ->assertSee('Decoration')
            ->assertSee('Tables, seating, cabinetry, and architectural joinery tailored to proportion.')
            ->assertSee('Floor, table, and pendant luminaires in patinated brass, stone, and glass.')
            ->assertSee('Sculptures and tactile wall reliefs created for gallery-grade interiors.')
            ->assertSee('Decorative vessels, objects, and architectural signage with quiet character.')
            ->getContent();

        $this->assertSame(4, substr_count($html, 'class="about__card"'));
        $this->assertStringNotContainsString('Kiln-Dried Perhutani Teak', $html);
    }

    public function test_about_memakai_teks_dari_pengaturan_dan_aman(): void
    {
        Pengaturan::create(['key' => 'about_stats', 'value' => json_encode([['angka' => '9 Gen', 'label' => 'Uji']])]);
        Pengaturan::create(['key' => 'about_judul', 'value' => "Baris Satu\nBaris Dua"]);

        $this->get('/')->assertOk()
            ->assertSee('9 Gen')
            ->assertSee('Baris Satu<br />', false);

        Pengaturan::where('key', 'about_judul')->first()->update(['value' => '<script>alert(1)</script>']);

        $this->get('/')->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_judul_dan_meta_halaman_mengikuti_pengaturan(): void
    {
        Pengaturan::create(['key' => 'meta_title', 'value' => 'Judul Uji']);
        Pengaturan::create(['key' => 'meta_description', 'value' => 'Deskripsi uji untuk Google']);

        $this->get('/')->assertOk()
            ->assertSee('<title>Judul Uji</title>', false)
            ->assertSee('<meta name="description" content="Deskripsi uji untuk Google">', false)
            ->assertSee('<link rel="canonical"', false);
    }

    public function test_meta_halaman_aman_dari_penyisipan_html(): void
    {
        Pengaturan::create(['key' => 'meta_title', 'value' => '"><script>alert(1)</script>']);

        $this->get('/')->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_cta_memakai_pengaturan_dan_wa_link(): void
    {
        Pengaturan::create(['key' => 'whatsapp', 'value' => '+62 811-2222-3333']);
        Pengaturan::create(['key' => 'cta_pesan_wa', 'value' => 'Pesan uji CTA']);
        Pengaturan::create(['key' => 'cta_tombol', 'value' => 'Hubungi Kami']);
        Pengaturan::create(['key' => 'cta_judul', 'value' => "Baris A\nBaris B"]);

        $this->get('/')->assertOk()
            ->assertSee('https://wa.me/6281122223333?text=Pesan%20uji%20CTA', false)
            ->assertSee('Hubungi Kami')
            ->assertSee('Baris A<br />', false);
    }

    public function test_footer_memakai_pengaturan_bukan_config_lama(): void
    {
        Pengaturan::create(['key' => 'email', 'value' => 'uji@contoh.id']);
        Pengaturan::create(['key' => 'whatsapp_tampil', 'value' => '+62 811-0000-0000']);
        Pengaturan::create(['key' => 'instagram', 'value' => '@akun.uji']);
        Pengaturan::create(['key' => 'tiktok', 'value' => 'tiktok.uji']);
        Pengaturan::create(['key' => 'footer_tagline', 'value' => 'Tagline Uji']);
        Pengaturan::create(['key' => 'alamat', 'value' => "Jalan Uji 1\nKota Uji"]);

        $this->get('/')->assertOk()
            ->assertSee('mailto:uji@contoh.id', false)
            ->assertSee('WhatsApp (+62 811-0000-0000)')
            ->assertSee('https://instagram.com/akun.uji', false)
            ->assertSee('Instagram (@akun.uji)')
            ->assertDontSee('@@akun.uji')
            ->assertSee('https://tiktok.com/@tiktok.uji', false)
            ->assertSee('Tagline Uji')
            ->assertSee('Jalan Uji 1<br />', false);
    }

    public function test_news_memakai_pengaturan_dan_tersembunyi_jika_kosong(): void
    {
        Pengaturan::create(['key' => 'news_judul', 'value' => 'Judul News Uji']);

        $this->get('/')->assertOk()
            ->assertSee('Judul News Uji')
            ->assertSee('id="news"', false);

        Berita::query()->delete();

        $this->get('/')->assertOk()
            ->assertDontSee('id="news"', false);
    }

    public function test_view_tidak_lagi_memakai_config_kontak_lama(): void
    {
        foreach (File::allFiles(resource_path('views')) as $berkas) {
            $this->assertStringNotContainsString(
                "config('customliving.",
                File::get($berkas->getPathname()),
                'Masih memakai config lama: '.$berkas->getRelativePathname()
            );
        }
    }
}
