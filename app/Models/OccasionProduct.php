<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OccasionProduct extends Model
{
    use HasFactory;
    protected $table = 'occasion_products';
    protected $primaryKey = 'occasion_product_ID';
    

    protected $fillable = [
        'product_ID', 'discount', 'value', 'note', 'end_Date', 'occasion_Name', 'description'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_ID', 'product_ID');
    }
}