<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'surveys';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    public function surveyCustomer()
    {
        return $this->hasMany(SurveyCustomer::class);
    }

    public function surveyCustomerDetail()
    {
        return $this->hasMany(SurveyCustomerDetail::class);
    }

    public function surveyQuestion()
    {
        return $this->hasMany(SurveyQuestion::class);
    }

    public function surveyResponse()
    {
        return $this->hasOne(SurveyResponse::class);
    }

}
