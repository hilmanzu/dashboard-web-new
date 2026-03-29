<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'positions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'origin_id',
        'level',
        'code',
        'direct_supervisor',
    ];


    public function userInfos()
    {
        return $this->hasMany(UserInfo::class,'id','position_id');
    }
}
