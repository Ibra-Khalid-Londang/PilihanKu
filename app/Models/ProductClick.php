<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductClick extends Model
{
    use HasFactory;

    // Izinkan mass assignment untuk kolom product_id
    protected $fillable = ['product_id'];

    // Relasi kebalikan: Satu data klik dimiliki oleh satu Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}