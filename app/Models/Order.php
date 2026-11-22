<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'table_number',
        'table_id',
        'customer_name',
        'customer_phone',
        'shipping_address',
        'total_amount',
        'status',
        'notes',
        'snap_token',
        'payment_type',
        'transaction_id',
        'payment_status',
        'tracking_token',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }

    

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function table()
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public static function generateOrderNumber(): string
    {
        $lastOrder = self::orderBy('id', 'desc')->first();
        if (!$lastOrder) {
            return '1000';
        }
        return (string) ((int) $lastOrder->order_number + 1);
    }

    /**
     * Get the sequential order number for a given table (how many orders placed at this table today).
     */
    public function getTableOrderSequenceAttribute(): int
    {
        if (!$this->table_number) return 1;
        return self::where('table_number', $this->table_number)
            ->whereDate('created_at', $this->created_at->toDateString())
            ->where('id', '<=', $this->id)
            ->count();
    }
}
