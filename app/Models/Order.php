<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'user_name', 'phone', 'address', 'payment', 'total', 'status',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    // Дәріс 14: тапсырыстың өмірлік циклі (мәртебе => [атауы, badge түсі])
    public const STATUSES = [
        'pending'    => ['Күтуде', 'secondary'],
        'confirmed'  => ['Расталды', 'info'],
        'processing' => ['Өңделуде', 'primary'],
        'shipped'    => ['Жолда', 'warning'],
        'delivered'  => ['Жеткізілді', 'success'],
        'cancelled'  => ['Болдырылмады', 'danger'],
    ];

    // Рұқсат етілген ауысулар (Business Rules) — тек сервер деңгейінде тексеріледі
    public static function allowedNext(string $status): array
    {
        return match ($status) {
            'pending'    => ['confirmed', 'cancelled'],
            'confirmed'  => ['processing', 'cancelled'],
            'processing' => ['shipped'],
            'shipped'    => ['delivered'],
            'delivered', 'cancelled' => [],
            default      => [],
        };
    }

    // orders (1:N) order_items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return __(self::STATUSES[$this->status][0] ?? $this->status);
    }

    public function statusColor(): string
    {
        return self::STATUSES[$this->status][1] ?? 'secondary';
    }
}
