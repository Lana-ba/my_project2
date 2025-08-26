<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderProduct extends Model
{
    protected $table = 'order_products';
    protected $primaryKey = 'order_product_ID'; // موجود في ERD
   

    protected $fillable = ['order_ID', 'product_ID', 'quantity', 'price'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_ID', 'order_ID');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_ID', 'product_ID');
    }
}