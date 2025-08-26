<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Component extends Model
{
    use HasFactory;
    protected $table = 'components';
    protected $primaryKey = 'component_ID';
    

    protected $fillable = ['name', 'type'];

    public function customChocolates(): BelongsToMany
    {
        return $this->belongsToMany(CustomChocolate::class, 'component_custom_chocolates', 'component_ID', 'custom_Chocolate_ID')
           ->withTimestamps();
    }
}