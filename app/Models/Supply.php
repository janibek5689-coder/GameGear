<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    protected $fillable = [
        'supplier_id', 'product_id', 'user_id',
        'quantity', 'unit_cost', 'status', 'received_at',
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'received_at' => 'datetime',
    ];

    public const STATUS_LABELS = [
        'ordered'   => ['Жолда', 'warning'],
        'received'  => ['Қабылданды', 'success'],
        'cancelled' => ['Болдырылмады', 'secondary'],
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return __(self::STATUS_LABELS[$this->status][0] ?? $this->status);
    }

    public function statusColor(): string
    {
        return self::STATUS_LABELS[$this->status][1] ?? 'secondary';
    }
}
