<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ShoppingCart extends Model
{
    use HasFactory;
    protected $table = 'shopping_carts';
    protected $primaryKey = 'cart_ID';
   

    protected $fillable = ['user_ID'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_ID', 'user_ID');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'cart_products', 'cart_ID', 'product_ID')
                    ->withPivot(['quantity'])
                    ->withTimestamps();
    }
}