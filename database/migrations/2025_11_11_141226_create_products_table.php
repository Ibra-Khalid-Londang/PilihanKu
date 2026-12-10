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
            $table->id();
            
            // Relasi ke kategori
            $table->foreignId('category_id')->constrained('categories');
            
            $table->string('title');
            
            // ▼▼▼ KOLOM BARU ▼▼▼
            $table->text('description')->nullable(); 
            
            // Kolom gambar
            $table->string('image')->nullable();
            
            // Link affiliate
            $table->text('affiliate_link');
            
            // Hitungan klik
            $table->bigInteger('click_count')->default(0);
            
            $table->timestamps();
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