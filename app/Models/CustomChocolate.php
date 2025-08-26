<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class CustomChocolate extends Model
{
    use HasFactory;
    protected $table = 'custom_chocolates';
    protected $primaryKey = 'custom_chocolate_ID';
   

    protected $fillable = [
        'user_ID',        
        'base_product_ID',
        'base_type',
        'quantity',
        'price',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_ID', 'user_ID');
    }

      public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'base_product_ID', 'product_ID');
    }

    public function components(): BelongsToMany
    {
        return $this->belongsToMany(Component::class, 'component_custom_chocolates', 'custom_chocolate_ID', 'component_ID')
                    ->withTimestamps();
    }
}