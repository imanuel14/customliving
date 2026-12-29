<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function show(Produk $produk): View
    {
        $produk->load(['kategori', 'material']);

        return view('products.show', compact('produk'));
    }
}
