<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\PoinKeunggulan;
use App\Models\Produk;
use App\Models\SlideHero;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::orderBy('urutan')->get();
        $aktif    = $request->query('kategori');

        $produk = Produk::with('kategori')
            ->when($aktif, fn ($q) => $q->whereHas('kategori', fn ($k) => $k->where('slug', $aktif)))
            ->orderBy('id')
            ->get();

        $berita = Berita::orderByDesc('tanggal')->take(3)->get();
        $slides = SlideHero::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();
        $poin   = PoinKeunggulan::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();

        return view('home', compact('kategori', 'aktif', 'produk', 'berita', 'slides', 'poin'));
    }
}