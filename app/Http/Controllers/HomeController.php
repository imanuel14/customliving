<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Material;
use App\Models\Produk;
use App\Models\SlideHero;
use App\Models\TickerProduk;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        return view('home', array_merge($this->catalogData($request), [
            'aboutCards' => $this->aboutCards(),
            'berita' => Berita::orderByDesc('tanggal')->take(3)->get(),
            'produkBergerak' => TickerProduk::query()
                ->where('aktif', true)
                ->with('produk:id,nama,gambar')
                ->orderBy('urutan')
                ->orderBy('id')
                ->get()
                ->pluck('produk'),
            'slides' => SlideHero::where('aktif', true)->orderBy('urutan')->orderBy('id')->get(),
        ]));
    }

    /**
     * @return list<array{title: string, description: string, image: string}>
     */
    private function aboutCards(): array
    {
        $products = Produk::query()
            ->whereKey([104, 105, 103, 102])
            ->get()
            ->keyBy('id');
        $fallbackProductIds = [104, 105, 103, 102];

        return collect(pengaturan('about_cards'))
            ->values()
            ->map(function (array $card, int $index) use ($fallbackProductIds, $products): array {
                $fallbackImage = $products->get($fallbackProductIds[$index] ?? 0)?->gambar_url
                    ?? asset('images/hero/produk1.png');
                $imagePath = $card['image'] ?? null;

                return [
                    'title' => $card['title'] ?? '',
                    'description' => $card['description'] ?? '',
                    'image' => is_string($imagePath) && $imagePath !== ''
                        ? gambar_url($imagePath)
                        : $fallbackImage,
                ];
            })
            ->all();
    }

    public function collection(Request $request): View
    {
        return view('catalog', $this->catalogData($request));
    }

    /**
     * @return array{
     *     kategori: Collection,
     *     aktif: ?string,
     *     produk: Collection,
     *     material: Collection,
     *     materialAktif: ?string,
     *     tampilkanMaterial: bool
     * }
     */
    private function catalogData(Request $request): array
    {
        $kategori = Kategori::orderBy('urutan')->get();

        // Hanya teks yang diterima. Array (?kategori[]=x) atau nilai kosong diabaikan.
        $aktif = $request->query('kategori');
        $aktif = is_string($aktif) && $aktif !== '' ? $aktif : null;

        // Filter material via query string tetap tersedia untuk tautan versi sebelumnya.
        $mentah = $request->query('material');
        $tampilkanMaterial = is_string($mentah);
        $materialAktif = $tampilkanMaterial && $mentah !== '' && $mentah !== 'semua' ? $mentah : null;

        $material = Material::has('produk')->orderBy('urutan')->get();
        $produk = Produk::with('kategori')
            ->when($aktif, fn ($q) => $q->whereHas('kategori', fn ($k) => $k->where('slug', $aktif)))
            ->when($materialAktif, fn ($q) => $q->whereHas('material', fn ($m) => $m->where('slug', $materialAktif)))
            ->orderBy('id')
            ->get();

        return [
            'kategori' => $kategori,
            'aktif' => $aktif,
            'produk' => $produk,
            'material' => $material,
            'materialAktif' => $materialAktif,
            'tampilkanMaterial' => $tampilkanMaterial,
        ];
    }
}
