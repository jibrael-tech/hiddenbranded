<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'category',
        'brand',
        'image',
        'is_best_seller',
        'is_new_stock',
        'stock_quantity',
        'size',
        'color',
        'status',
    ];

    protected $casts = [
        'is_best_seller' => 'boolean',
        'is_new_stock' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function scopeBestSellers($query)
    {
        return $query->where('is_best_seller', true);
    }

    public function scopeNewStock($query)
    {
        return $query->where('is_new_stock', true);
    }
}
