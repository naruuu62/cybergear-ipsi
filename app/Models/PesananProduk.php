<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananProduk extends Model
{
    protected $table = 'pesanan_produk';

    protected $fillable = [
        'IDpesanan',
        'produkID',
        'nama_produk',
        'jumlah',
        'harga_satuan',
        'subtotal_item',
    ];

    protected $casts = [
        'harga_satuan'  => 'double',
        'subtotal_item' => 'double',
        'jumlah'        => 'integer',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'IDpesanan', 'IDpesanan');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produkID', 'produkID');
    }
}