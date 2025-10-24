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
        Schema::table('products', function (Blueprint $table) {
            $table->integer('stock_quantity')->default(0)->after('retail_price');
            $table->integer('min_stock_level')->default(10)->after('stock_quantity');
            $table->integer('max_stock_level')->default(1000)->after('min_stock_level');
            $table->boolean('track_stock')->default(true)->after('max_stock_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock_quantity', 'min_stock_level', 'max_stock_level', 'track_stock']);
        });
    }
};