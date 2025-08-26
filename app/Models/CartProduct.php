<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartProduct extends Model
{
    protected $table = 'cart_product';
    protected $primaryKey = 'cart_product_ID';


    protected $fillable = ['cart_ID', 'product_ID', 'quantity'];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(ShoppingCart::class, 'cart_ID', 'cart_ID');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_ID', 'product_ID');
    }
}