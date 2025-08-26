<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $primaryKey = 'order_ID';
    

    protected $fillable = ['user_ID', 'promo_Code_ID', 'delivery_info_ID', 'status', 'order_date', 'customer_address'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_ID', 'user_ID');
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_ID', 'promo_code_ID');
    }

    public function deliveryInfo(): BelongsTo
    {
        return $this->belongsTo(DeliveryInfo::class, 'delivery_info_ID', 'delivery_info_ID');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'order_products', 'order_ID', 'product_ID')
                    ->withPivot(['quantity', 'price'])
                    ->withTimestamps();
    }
}