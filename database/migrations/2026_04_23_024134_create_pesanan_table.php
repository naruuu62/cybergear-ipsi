<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom sesuai Class Diagram Tugas 2:
     *   + IDpesanan   : String (PK)
     *   + customerID  : String (FK)
     *   + nama_produk : String
     *   + total_harga : Double
     *
     * Ditambah kolom untuk proses checkout:
     *   shipping_*, payment_method, status, promo_code
     */
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {

            $table->string('IDpesanan')->primary();          // PK: "ORD-20260423-XXXX"

            // Relasi ke user/customer
            $table->unsignedBigInteger('customerID');

            // Snapshot produk (bisa multi-item via pivot, tapi sesuai diagram: satu field)
            $table->string('nama_produk');                   // nama produk (atau JSON jika multi)
            $table->double('total_harga');

            // Rincian harga
            $table->double('subtotal');
            $table->double('ongkir')->default(0);
            $table->double('pajak')->default(0);

            // Alamat pengiriman
            $table->string('shipping_nama');
            $table->string('shipping_alamat');
            $table->string('shipping_kota');
            $table->string('shipping_provinsi');
            $table->string('shipping_kodepos');
            $table->string('shipping_telepon')->nullable();

            // Pembayaran
            $table->enum('payment_method', ['credit_card', 'crypto', 'wallet'])
                  ->default('credit_card');

            // Status pesanan
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])
                  ->default('pending');

            // Promo
            $table->string('promo_code')->nullable();
            $table->double('diskon')->default(0);

            $table->timestamps();

            $table->foreign('customerID')->references('id')->on('users')->onDelete('cascade');
        });

        // Pivot table: detail item per pesanan (karena satu pesanan bisa multi-produk)
        Schema::create('pesanan_produk', function (Blueprint $table) {
            $table->id();
            $table->string('IDpesanan');
            $table->string('produkID');
            $table->string('nama_produk');
            $table->integer('jumlah');
            $table->double('harga_satuan');
            $table->double('subtotal_item');
            $table->timestamps();

            $table->foreign('IDpesanan')->references('IDpesanan')->on('pesanans')->onDelete('cascade');
            $table->foreign('produkID')->references('produkID')->on('produks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_produk');
        Schema::dropIfExists('pesanans');
    }
};