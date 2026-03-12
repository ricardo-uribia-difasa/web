<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'image', 'is_active', 'has_promotion', 'promotion_price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'promotion_price' => 'decimal:2',
            'is_active' => 'boolean',
            'has_promotion' => 'boolean',
        ];
    }
}
