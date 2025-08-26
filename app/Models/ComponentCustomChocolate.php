<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComponentCustomChocolate extends Model
{
    use HasFactory;
    protected $table = 'component_custom_chocolates';
   protected $primaryKey = 'component_custom_chocolate_ID';
    

    protected $fillable = ['component_ID', 'custom_chocolate_ID'];

    public function component(): BelongsTo
    {
        return $this->belongsTo(Component::class, 'component_ID', 'component_ID');
    }

    public function customChocolate(): BelongsTo
    {
        return $this->belongsTo(CustomChocolate::class, 'custom_chocolate_ID', 'custom_chocolate_ID');
    }
}




