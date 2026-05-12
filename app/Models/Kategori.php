<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = [
        'kategori_nama',
        'kategori_deskripsi',
    ];
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
