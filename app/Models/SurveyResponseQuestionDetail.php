<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponseQuestionDetail extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_response_question_details';   

    public function surveyResponseQuestion()
    {
        return $this->belongsTo(SurveyResponseQuestion::class);
    }

    public function surveyResponseQuestionList()
    {
        return $this->hasMany(SurveyResponseQuestionList::class);
    }
}
