<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorefrontProduct extends Model
{
    protected $fillable = [
        'id',
        'name',
        'slug',
        'product_type',
        'category',
        'category_label',
        'sku',
        'regular_price',
        'sale_price',
        'price',
        'in_stock',
        'is_steel',
        'image',
        'short_description',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'float',
            'sale_price' => 'float',
            'price' => 'float',
            'in_stock' => 'boolean',
            'is_steel' => 'boolean',
        ];
    }

    public function variations(): HasMany
    {
        return $this->hasMany(StorefrontProductVariation::class, 'product_id')->orderBy('id');
    }
}
