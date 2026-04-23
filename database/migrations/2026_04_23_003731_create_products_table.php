<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('series')->nullable();
            $table->text('short_description')->nullable();
            $table->text('long_description')->nullable();
            $table->decimal('price', 15, 2);
            $table->decimal('original_price', 15, 2)->nullable();
            $table->integer('discount_percent')->default(0);
            $table->string('stock_status')->default('ready');
            $table->integer('stock_qty')->default(0);
            $table->string('main_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->json('tech_tags')->nullable();
            $table->string('switch_type')->nullable();
            $table->string('polling_rate')->nullable();
            $table->string('connectivity')->nullable();
            $table->string('backlighting')->nullable();
            $table->string('chassis')->nullable();
            $table->string('feature_1_title')->nullable();
            $table->text('feature_1_desc')->nullable();
            $table->string('feature_2_title')->nullable();
            $table->text('feature_2_desc')->nullable();
            $table->timestamps();
        });

        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('reviewer_name');
            $table->string('reviewer_tag')->nullable();
            $table->tinyInteger('rating');
            $table->text('review_text');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('products');
    }
};
