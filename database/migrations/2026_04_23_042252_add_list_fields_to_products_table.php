<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->nullable()->after('series');
            $table->json('spec_tags')->nullable()->after('tech_tags');
            $table->boolean('is_hot_sell')->default(false)->after('stock_status');
            $table->boolean('is_pre_order')->default(false)->after('is_hot_sell');
            $table->text('list_description')->nullable()->after('long_description');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['category','spec_tags','is_hot_sell','is_pre_order']);
        });
    }
};