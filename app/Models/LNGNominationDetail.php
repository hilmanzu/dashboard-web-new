<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LNGNominationDetail extends Model
{
    use HasFactory;

    protected $fillable =
        [
            'lng_nominations_days_id',
            'start_time',
            'end_time',
            'tua',
            'pgn',
            'total',
            'pli_availability',
            'is_revision',
        ];

    protected $table = "lng_nomination_details";

    public function day()
    {
        return $this->belongsTo(LNGNominationDay::class,'lng_nomination_day_id','id');
    }
}
