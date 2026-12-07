<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'brand', 'description',
        'price', 'stock', 'min_stock', 'image', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // many-to-many: products <-> suppliers (аралық кесте product_supplier)
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class)
            ->withPivot('purchase_price', 'lead_days')
            ->withTimestamps();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function supplies()
    {
        return $this->hasMany(Supply::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
