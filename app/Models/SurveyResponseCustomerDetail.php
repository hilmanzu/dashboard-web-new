<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponseCustomerDetail extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_response_customer_details';   

    public function surveyResponse()
    {
        return $this->belongsTo(SurveyResponse::class);
    }

    public function surveyCustomerDetail()
    {
        return $this->belongsTo(SurveyCustomerDetail::class);
    }

}
