<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponseQuestion extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_response_questions';   

    public function surveyResponse()
    {
        return $this->belongsTo(SurveyResponse::class);
    }

    public function surveyResponseQuestionDetail()
    {
        return $this->hasMany(SurveyResponseQuestionDetail::class);
    }
}
