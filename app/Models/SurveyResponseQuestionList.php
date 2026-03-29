<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponseQuestionList extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_response_question_lists';   

    public function surveyResponseQuestionDetail()
    {
        return $this->belongsTo(SurveyResponseQuestionDetail::class);
    }
}
