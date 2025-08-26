<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $primaryKey = 'Product_ID';
   

    protected $fillable = [
        'category_ID', 'name', 'description', 'price', 'quantity', 'component', 'expiration_date'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_ID', 'category_ID');
    }

    
    public function favoriteRecords(): HasMany
    {
        return $this->hasMany(Favorite::class, 'Product_ID', 'Product_ID');
    }

   
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'Product_ID', 'Product_ID');
    }

   
    public function shoppingCarts(): BelongsToMany
    {
        return $this->belongsToMany(ShoppingCart::class, 'cart_products', 'Product_ID', 'cart_ID')
                    ->withPivot(['quantity'])
                    ->withTimestamps();
    }

    
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_products', 'product_ID', 'order_ID')
                    ->withPivot(['quantity', 'price']) 
                    ->withTimestamps();
    }

   
    public function chocolateBoxes(): BelongsToMany
    {
        return $this->belongsToMany(ChocolateBox::class, 'box_products', 'product_ID', 'box_ID')
                    ->withPivot(['quantity'])
                    ->withTimestamps();
    }

    public function occasionProducts(): HasMany
    {
        return $this->hasMany(OccasionProduct::class, 'product_ID', 'product_ID');
    }

    public function suggestions(): HasMany
    {
        return $this->hasMany(SuggestProduct::class, 'product_ID', 'product_ID');
    }
}