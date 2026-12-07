<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name', 'contact_name', 'phone', 'email', 'city'];

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('purchase_price', 'lead_days')
            ->withTimestamps();
    }

    // suppliers (1:N) supplies
    public function supplies()
    {
        return $this->hasMany(Supply::class);
    }
}
