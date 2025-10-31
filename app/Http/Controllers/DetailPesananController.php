<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPesanan;

class DetailPesananController extends Controller
{
    public function index()
    {
        $detailPesanans = DetailPesanan::all();
        return view('detail_pesanan.index', compact('detailPesanans'));
    }
}
