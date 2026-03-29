<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyCustomerDetail extends Model
{
    use HasFactory;

    const TYPE_SHORT_ANSWER = 1;
    const TYPE_PARAGPAPH = 2;
    const TYPE_SCALE = 3;
    const TYPE_DATETIME = 4;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_customer_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'survey_id',
        'order',
        'type',
        'text',
    ];

    public static function getTypes() 
    {
        return [
            self::TYPE_SHORT_ANSWER => "Jawaban Singkat",
            self::TYPE_PARAGPAPH => "Paragraf",
            self::TYPE_SCALE => "Skala",
            self::TYPE_DATETIME => "Tanggal & Waktu"
        ];
    }

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

}
