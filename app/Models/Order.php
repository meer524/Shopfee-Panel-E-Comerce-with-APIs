<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'subtotal',
        'tax',
        'shipping_fee',
        'total_amount',
        'payment_method',
        'payment_status',
        'shipping_address',
        'notes',
        'confirmed_at',
        'packed_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
    ];

    protected $casts = [
        'shipping_address' => 'array', // stored as JSON
        'confirmed_at'     => 'datetime',
        'shipped_at'       => 'datetime',
        'packed_at'        => 'datetime',
        'delivered_at'     => 'datetime',
        'cancelled_at'     => 'datetime',
        'subtotal'         => 'float',
        'tax'              => 'float',
        'shipping_fee'     => 'float',
        'total_amount'     => 'float',
    ];

    // ✅ Status flow — what comes next
    public static $statusFlow = [

        'pending'    => ['confirmed', 'cancelled'],
        'confirmed'  => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped'    => ['delivered', 'cancelled'],
        'delivered'  => [],
        'cancelled'  => [],
    ];

    // ✅ Check if status transition is valid
    public function canTransitionTo(string $newStatus): bool
    {
        return in_array($newStatus, self::$statusFlow[$this->status] ?? []);
    }

    // ================
    // RELATIONSHIPS
    // ================

    // Order belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Order has many items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ================
    // HELPERS
    // ================

    // Auto-generate order number
    public static function generateOrderNumber(): string
    {
        $date   = now()->format('Ymd');
        $count  = self::whereDate('created_at', today())->count() + 1;
        return 'ORD-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // Scope — filter by status
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope — filter by date range
    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }
}
