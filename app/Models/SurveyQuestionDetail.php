<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyQuestionDetail extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_question_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'survey_question_id',
        'name',
        'order',
    ];


    public function surveyQuestion()
    {
        return $this->belongsTo(SurveyQuestion::class);
    }

    public function surveyQuestionList()
    {
        return $this->hasMany(SurveyQuestionList::class);
    }

}
