<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'description', 'price', 'compare_at_price',
        'category', 'stock', 'sku', 'tags',
        'is_featured', 'status'
    ];

    protected $casts = [
        'tags'             => 'array',
        'price'            => 'float',
        'compare_at_price' => 'float',
        'is_featured'      => 'boolean',
        'stock'            => 'integer',
    ];

    // ================
    // RELATIONSHIPS
    // ================

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ================
    // HELPERS
    // ================

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }
}
