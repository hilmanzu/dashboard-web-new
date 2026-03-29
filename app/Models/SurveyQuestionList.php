<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyQuestionList extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_question_lists';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'survey_question_detail_id',
        'order',
        'type',
        'text',
    ];


    public function surveyQuestionDetail()
    {
        return $this->belongsTo(SurveyQuestionDetail::class);
    }

}
