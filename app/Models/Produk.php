<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    /**
     * Primary key sesuai class diagram: produkID (String)
     */
    protected $primaryKey = 'produkID';
    public $incrementing  = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'produkID',
        'namaproduk',
        'harga',
        'stok',
        'foto',
        'deskripsi',
        'kategori',
    ];

    protected $casts = [
        'harga' => 'double',
        'stok'  => 'integer',
    ];

    // ── Relasi ──────────────────────────────────────────────

    /** Satu produk bisa ada di banyak baris keranjang */
    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class, 'produkID', 'produkID');
    }

    /** Satu produk bisa ada di banyak pesanan */
    // public function pesanans()
    // {
    //     return $this->hasMany(Pesanan::class, 'produkID', 'produkID');
    // }

    /** Satu produk bisa punya banyak ulasan */
    // public function ulasans()
    // {
    //     return $this->hasMany(UlasanProduk::class, 'produkID', 'produkID');
    // }

    // ── Helper ──────────────────────────────────────────────

    /** Apakah produk masih tersedia? */
    public function tersedia(): bool
    {
        return $this->stok > 0;
    }

    /** Format harga ke Rupiah */
    public function hargaFormatted(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}