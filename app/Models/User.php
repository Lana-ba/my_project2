<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;



class User extends Model
{
   use HasFactory;
    protected $table = 'users';              
    protected $primaryKey = 'user_ID';      


    protected $fillable = [
        'user_name',
        'user_email',
        'user_Password',
    ];

   
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'user_ID', 'user_ID');
    }

   
    public function chocolateBoxes(): HasMany
    {
        return $this->hasMany(ChocolateBox::class, 'user_ID', 'user_ID');
    }

    
    public function favoriteRecords(): HasMany
    {
        return $this->hasMany(Favorite::class, 'user_ID', 'user_ID');
    }


    public function favoriteProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'favorites', 'user_ID', 'Product_ID');
    }

    
    public function shoppingCart(): HasOne
    {
        return $this->hasOne(ShoppingCart::class, 'user_ID', 'user_ID');
    }

    
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'user_ID', 'user_ID');
    }

    
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_ID', 'user_ID');
    }
    
      public function customChocolates(): HasMany
       {
        return $this->hasMany(CustomChocolate::class, 'user_ID', 'user_ID');
        }
}