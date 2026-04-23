<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjangs';

    protected $fillable = [
        'customerID',
        'produkID',
        'nama_produk',
        'jumlah',
        'total_harga',
    ];

    protected $casts = [
        'total_harga' => 'double',
        'jumlah'      => 'integer',
    ];

    /**
     * Relasi ke model Produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produkID', 'produkID');
    }

    /**
     * Relasi ke model Customer (User)
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customerID');
    }
}