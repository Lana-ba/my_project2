<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuggestProduct extends Model
{
    use HasFactory;
    protected $table = 'suggest_products';
    protected $primaryKey = 'suggest_product_ID';
   

    protected $fillable = ['product_ID', 'answer_ID'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_ID', 'product_ID');
    }

    public function answer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'answer_ID', 'answer_ID');
    }
}