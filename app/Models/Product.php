<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'product_code',
        'name',
        'description',
        'price',
        'stock',
    ];

    protected static function booted()
    {
        static::creating(function ($product) {
            $product->product_code = 'PRD-' . strtoupper(Str::random(8));
            // dd('creating fired');
        });
    }
}
