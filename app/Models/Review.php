<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['product_id', 'user_id', 'rating', 'comment'];

    // ================
    // RELATIONSHIPS
    // ================

    // Reviews belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Reviews belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
