<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ChocolateBox extends Model
{
    use HasFactory;
    protected $table = 'chocolate_boxs';
    protected $primaryKey = 'box_ID';
    

    protected $fillable = ['user_ID', 'box_name', 'box_image', 'box_price', 'box_type','is_custom'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_ID', 'user_ID');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'box_products', 'box_ID', 'product_ID')
                    ->withPivot(['quantity'])
                    ->withTimestamps();
    }
}