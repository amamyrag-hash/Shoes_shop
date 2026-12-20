<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = ['customer_id' , 'total_amount' , 'status' ,'invoice_time'];

    public function customer()
    {
        $this->belongsTo(Customer::class);
    }

    public function items()
    {
        $this->hasMany(OrderItem::class);
    }
 
}
