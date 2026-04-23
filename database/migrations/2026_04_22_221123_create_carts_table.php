<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * php artisan migrate
     */
    public function up(): void
    {
        Schema::create('keranjangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customerID')->constrained('users')->cascadeOnDelete();
            $table->string('produkID');          // FK ke tabel produks
            $table->string('nama_produk');       // Disimpan untuk snapshot harga
            $table->integer('jumlah')->default(1);
            $table->double('total_harga');
            $table->timestamps();

            // Foreign keys — sesuaikan nama tabel dengan yang dipakai kelompok
            // $table->foreign('produkID')->references('produkID')->on('produks')->cascadeOnDelete();

            // Satu customer hanya boleh punya satu baris per produk
            $table->unique(['customerID', 'produkID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjangs');
    }
};