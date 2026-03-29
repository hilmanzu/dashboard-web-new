<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LNGNominationDay extends Model
{
    use HasFactory;

    protected $table = "lng_nomination_days";

    protected $fillable =
        [
            'lng_nomination_id',
            'operation_day',
            'operation_date',
        ];

    public function details()
    {
        return $this->hasMany(LNGNominationDetail::class,'lng_nomination_day_id','id');
    }

    public function nomination()
    {
        return $this->belongsTo(LNGNomination::class, 'lng_nomination_id', 'id');
    }
}
