<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanProduk extends Model {
    protected $table = 'ulasan_produks';

    protected $fillable = [
    'IDpesanan',
    'customerID',
    'nama',
    'namaproduk',
    'foto',
    'isi_ulasan',
    'rating',
    'produkID',
];

public function produk() {
    return $this->belongsTo(Produk::class, 'produkID', 'produkID');
}

public function customer() {
    return $this->belongsTo(User::class, 'customerID');
}
}