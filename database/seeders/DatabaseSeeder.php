<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tambah 1 pelanggan
        $pelanggan = Pelanggan::create([
            'nama' => 'Keisya Azahra',
            'alamat' => 'Jl. Bandung No. 123',
            'email' => 'keisya@example.com',
            'no_telepon' => '08123456789',
        ]);

        // Tambah beberapa produk
        $produk1 = Produk::create([
            'nama' => 'Kaos Gym',
            'harga' => 120000,
            'stok' => 50,
            'deskripsi' => 'Kaos olahraga nyaman',
        ]);

        $produk2 = Produk::create([
            'nama' => 'Botol Minum',
            'harga' => 75000,
            'stok' => 100,
            'deskripsi' => 'Botol air stainless',
        ]);

        // Tambah 1 pesanan milik pelanggan tersebut
        $pesanan = Pesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'tanggal_pesanan' => now(),
            'status' => 'diproses',
            'total_harga' => ($produk1->harga + $produk2->harga),
        ]);

        // Tambah detail pesanan (produk1 dan produk2)
        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produk1->id,
            'jumlah' => 1,
            'harga_satuan' => $produk1->harga,
            'subtotal' => $produk1->harga,
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produk2->id,
            'jumlah' => 1,
            'harga_satuan' => $produk2->harga,
            'subtotal' => $produk2->harga,
        ]);
    }
}
    