<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Questionnaire extends Model
{
    use HasFactory;
    protected $table = 'questionnaires';
    protected $primaryKey = 'questionnaire_ID';
  
    protected $fillable = ['question_1', 'question_2', 'question_3'];

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'questionnaire_ID', 'questionnaire_ID');
    }
}