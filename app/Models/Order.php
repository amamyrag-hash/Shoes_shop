<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'total_amount',
        'status',
        'invoice_time',
    ];

    protected function casts(): array
    {
        return [
            'invoice_time' => 'datetime',
            'status' => OrderStatus::class,
            'total_amount' => 'decimal:2',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeVisibleTo(Builder $query,Customer $customer): Builder 
    {

        if ($customer->isAdmin()) {
            return $query;
        }

        return $query->where(
            'customer_id',
            $customer->id
        );
    }

    protected static function booted(): void
    {
        static::updating(function (Order $order) {

            if (
                $order->isDirty('status') &&
                $order->getRawOriginal('status') === OrderStatus::Pending->value &&
                $order->status === OrderStatus::Invoiced
            ) {
                $order->invoice_time = now();
            }
        });
    }
}