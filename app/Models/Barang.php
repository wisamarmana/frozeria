<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'barang_nama',
        'barang_harga_beli',
        'barang_harga_jual',
        'barang_satuan',
        'barang_stok',
        'barang_stok_minimum',
        'barang_lokasi_simpan',
        'barang_berat_atau_ukuran',
        'barang_deskripsi',
        'barang_gambar',
        'kategori_id',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
