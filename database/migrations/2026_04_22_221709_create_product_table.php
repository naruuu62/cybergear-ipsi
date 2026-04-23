<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * php artisan migrate
     *
     * Kolom sesuai Class Diagram Tugas 2:
     *   + produkID   : String  (PK)
     *   + namaproduk : String
     *   + harga      : Double
     *   + stok       : Integer
     *
     * Ditambah kolom praktis: foto, deskripsi, kategori
     */
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {

            // Primary key string (misal: "PRD-001")
            $table->string('produkID')->primary();

            $table->string('namaproduk');
            $table->double('harga');
            $table->integer('stok')->default(0);

            // Kolom tambahan (tidak wajib di diagram, tapi dipakai di blade)
            $table->string('foto')->nullable();          // path ke storage
            $table->text('deskripsi')->nullable();
            $table->string('kategori')->nullable();      // misal: Keyboard, Mouse, dll.

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};