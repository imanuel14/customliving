<?php

namespace App\Http\Controllers;
<<<<<<< HEAD

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\PoinKeunggulan;
use App\Models\Produk;
use App\Models\SlideHero;
use Illuminate\Http\Request;

=======
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Produk;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
class HomeController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::orderBy('urutan')->get();
<<<<<<< HEAD

        // Hanya teks yang diterima. ?kategori[]=x (array) atau nilai kosong diabaikan
        $aktif = $request->query('kategori');
        $aktif = is_string($aktif) && $aktif !== '' ? $aktif : null;
=======
        $aktif    = $request->query('kategori');
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4

        $produk = Produk::with('kategori')
            ->when($aktif, fn ($q) => $q->whereHas('kategori', fn ($k) => $k->where('slug', $aktif)))
            ->orderBy('id')
            ->get();

        $berita = Berita::orderByDesc('tanggal')->take(3)->get();
<<<<<<< HEAD
        $slides = SlideHero::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();
        $poin   = PoinKeunggulan::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();

        return view('home', compact('kategori', 'aktif', 'produk', 'berita', 'slides', 'poin'));
    }
}
=======

        return view('home', compact('kategori', 'aktif', 'produk', 'berita'));
    }
}
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
