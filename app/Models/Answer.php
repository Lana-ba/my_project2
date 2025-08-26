<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Answer extends Model
{
    use HasFactory;
    protected $table = 'answers';
    protected $primaryKey = 'answer_ID';
    

    protected $fillable = ['user_ID', 'questionnaire_ID', 'answer_text'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_ID', 'user_ID');
    }

    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(Questionnaire::class, 'questionnaire_ID', 'questionnaire_ID');
    }

    public function suggestions(): HasMany
    {
        return $this->hasMany(SuggestProduct::class, 'answer_ID', 'answer_ID');
    }
}