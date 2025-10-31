<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; // ⬅️ penting banget: pastikan ini ada

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::all(); // pakai Produk::all() bukan Produks
        return view('produk.index', compact('produks'));
    }
}
