<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id('produkID');          // Primary key sesuai diagram (produkID)
        $table->string('namaproduk');    // Nama produk
        $table->decimal('harga', 12, 0); // Harga dalam Rupiah, maks 12 digit
        $table->integer('stok');         // Jumlah stok
        $table->string('gambar')->nullable(); // Opsional: path foto produk
        $table->timestamps();            // created_at & updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
