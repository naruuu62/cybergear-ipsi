<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table      = 'pesanans';
    protected $primaryKey = 'IDpesanan';
    public $incrementing  = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'IDpesanan',
        'customerID',
        'nama_produk',
        'total_harga',
        'subtotal',
        'ongkir',
        'pajak',
        'shipping_nama',
        'shipping_alamat',
        'shipping_kota',
        'shipping_provinsi',
        'shipping_kodepos',
        'shipping_telepon',
        'payment_method',
        'status',
        'promo_code',
        'diskon',
    ];

    protected $casts = [
        'total_harga'   => 'double',
        'subtotal'      => 'double',
        'ongkir'        => 'double',
        'pajak'         => 'double',
        'diskon'        => 'double',
    ];

    // ── Relasi ──────────────────────────────────────────────

    public function customer()
    {
        return $this->belongsTo(User::class, 'customerID');
    }

    /** Detail item-item dalam pesanan ini */
    public function items()
    {
        return $this->hasMany(PesananProduk::class, 'IDpesanan', 'IDpesanan');
    }

    public function ulasans()
    {
        return $this->hasMany(UlasanProduk::class, 'IDpesanan', 'IDpesanan');
    }

    // ── Helper ──────────────────────────────────────────────

    /** Generate ID unik pesanan: ORD-YYYYMMDD-XXXX */
    public static function generateID(): string
    {
        $date   = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return "ORD-{$date}-{$random}";
    }

    /** Label status dalam Bahasa Indonesia */
    public function statusLabel(): string
    {
        return match($this->status) {
            'pending'    => 'Menunggu Konfirmasi',
            'processing' => 'Sedang Diproses',
            'shipped'    => 'Dalam Pengiriman',
            'delivered'  => 'Sudah Diterima',
            'cancelled'  => 'Dibatalkan',
            default      => $this->status,
        };
    }

    public function membuatpesanan(): void
    {
        $this->status = 'pending';
        $this->save();
    }

    public function membatalkanpesanan(): void
    {
        $this->status = 'cancelled';
        $this->save();
    }
}