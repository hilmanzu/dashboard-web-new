<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ship extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'imo_number', 'ship_owner_id'
    ];

    public function shipOwner()
    {
        return $this->belongsTo(ShipOwner::class);
    }
}
