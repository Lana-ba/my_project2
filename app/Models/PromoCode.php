<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCode extends Model
{
    use HasFactory;
    protected $table = 'promo_codes';
    protected $primaryKey = 'promo_code_ID';
    

    protected $fillable = ['code', 'discount_Percentage', 'discount_Value', 'is_Active'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'promo_code_ID', 'promo_code_ID');
    }
}