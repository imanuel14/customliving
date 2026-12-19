<?php

namespace App\Http\Controllers;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Produk;
use App\Http\Controllers\Controller;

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

        return view('home', compact('kategori', 'aktif', 'produk', 'berita'));
    }
}
