<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'category_id',
        'title',
        'image',
        'affiliate_link',
        'click_count',
        'description',
    ];

    /**
     * ▼▼▼ FUNGSI YANG HILANG ADA DI SINI ▼▼▼
     * Satu Produk DIMILIKI OLEH SATU Kategori
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}