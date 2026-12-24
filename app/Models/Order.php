<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;

use function Illuminate\Support\now;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = ['customer_id' , 'total_amount' , 'status' ,'invoice_time'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    

    public function casts()
    {
        return[
        'invoice_time'=>"datetime",
        'status'=>OrderStatus::class
        ];
    }

    public static function booted()
    {
        static::updating(function(Order $order){
            if(
                $order->isDirty("status")
                && $order->getOriginal("status")===OrderStatus::Pending
                && $order->status===OrderStatus::Invoiced
            ){
                $order->invoice_time = now();
            }
        });
    }

     public function scopevisibleTo(Builder $query , Customer $customer): Builder
    {
        if($this->isAdmin){
            return $query;
        }

        return $query->where('customer_id' , $customer->id);
    }
}
