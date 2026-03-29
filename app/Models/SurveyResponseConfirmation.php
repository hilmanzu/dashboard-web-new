<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponseConfirmation extends Model
{
    use HasFactory;

    const SIGNATURE_TYPE_DIGITAL = 1;
    const SIGNATURE_TYPE_WET = 2;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_response_confirmations';   

    public function surveyResponse()
    {
        return $this->belongsTo(SurveyResponse::class);
    }

}
