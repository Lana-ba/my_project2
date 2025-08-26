<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoxProduct extends Model
{
    protected $table = 'box_products';
    protected $primaryKey = ' box_product_ID'; 
    

    protected $fillable = ['box_ID', 'product_ID', 'quantity'];

    public function box(): BelongsTo
    {
        return $this->belongsTo(ChocolateBox::class, 'box_ID', 'box_ID');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_ID', 'product_ID');
    }
}