<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = Kategori::all();

        foreach ($kategoris as $kategori) {

            for ($i = 1; $i <= 15; $i++) {

                Barang::create([

                    'kategori_id' => $kategori->id,

                    'barang_nama' =>
                    $kategori->kategori_nama . ' ' . $i,

                    'barang_stok' =>
                    rand(0, 100),

                    'barang_stok_minimum' =>
                    rand(5, 20),

                    'barang_satuan' =>
                    'pcs',

                    'barang_harga_beli' =>
                    rand(10000, 100000),

                    'barang_harga_jual' =>
                    rand(15000, 150000),

                    'barang_lokasi_simpan' =>
                    'Gudang ' . chr(64 + $kategori->id),

                    'barang_berat_atau_ukuran' =>
                    rand(100, 1000) . ' gram',
                    
                    'barang_deskripsi' =>
                    'Produk frozen food berkualitas.',

                    'barang_gambar' => null

                ]);
            }
        }
    }
}
