<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_questions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'survey_id',
        'name',
        'order',
    ];


    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function surveyQuestionDetail()
    {
        return $this->hasMany(SurveyQuestionDetail::class);
    }

}
