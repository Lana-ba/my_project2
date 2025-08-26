<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;   
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    protected $table = 'categorys';
    protected $primaryKey = 'Category_ID';
   

    protected $fillable = ['category_name', 'category_image'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'Category_ID', 'Category_ID');
    }
}