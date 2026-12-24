<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory , SoftDeletes;

    protected $fillable = ['category_id','name' , 'sku', 'price', 'description', 'stock', 'image'];

    public function items() {
        return $this->belongsTo(OrderItem::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
