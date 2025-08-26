<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryInfo extends Model
{
    use HasFactory;
    protected $table = 'delivery_infos';
    protected $primaryKey = 'delivery_info_ID';
   

    protected $fillable = ['delivery_name', 'delivery_phone', 'is_available'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'delivery_info_ID', 'delivery_info_ID');
    }
}