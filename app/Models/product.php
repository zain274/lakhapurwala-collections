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
        'sale_price',
        'category',
        'image',
        'stock',
        'is_featured',
        'sizes',
        'colors',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'sale_price'  => 'decimal:2',
        'is_featured' => 'boolean',
        'sizes'       => 'array',
        'colors'      => 'array',
    ];

    // Scope: featured products
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope: in stock
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    // Scope: by category
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Get effective price (sale or regular)
    public function getEffectivePriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    // Get image URL
    public function getImageUrlAttribute()
    {
        return asset('images/products/' . $this->image);
    }

    // Check if on sale
    public function getOnSaleAttribute()
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    // Discount percentage
    public function getDiscountPercentAttribute()
    {
        if ($this->on_sale) {
            return round((($this->price - $this->sale_price) / $this->price) * 100);
        }
        return 0;
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}