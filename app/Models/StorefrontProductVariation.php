<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StorefrontProductVariation extends Model
{
    protected $fillable = [
        'id',
        'product_id',
        'attribute_name',
        'attribute_value',
        'sku',
        'regular_price',
        'sale_price',
        'price',
        'in_stock',
        'image',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'float',
            'sale_price' => 'float',
            'price' => 'float',
            'in_stock' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(StorefrontProduct::class, 'product_id');
    }
}
