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
        Schema::create('product_clicks', function (Blueprint $table) {
            $table->id();
            
            // Menyimpan ID produk yang diklik
            // onDelete('cascade') artinya jika produk dihapus, data kliknya juga ikut terhapus
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            $table->timestamps(); // Ini penting! Mencatat 'created_at' (Waktu Klik)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_clicks');
    }
};