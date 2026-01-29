<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'color',
        'color_name',
        'size',
        'material',
        'price_difference',
        'stock',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_difference' => 'decimal:2',
    ];

    /**
     * Get the product that owns this variant
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the final price of the variant
     */
    public function getFinalPrice()
    {
        return $this->product->price + $this->price_difference;
    }

    /**
     * Get the route key for model binding
     */
    public function getRouteKeyName()
    {
        return 'id';
    }
}
