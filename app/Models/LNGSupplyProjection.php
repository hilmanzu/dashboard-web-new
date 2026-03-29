<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LNGSupplyProjection extends Model
{
    use HasFactory;

    protected $table = "lng_supply_projections";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'est_departure', 'est_arrival', 'lng_source', 'lng_carrier', 'terminal', 'lng_nominated', 'cargo_number', 'administration_status', 'operational_status', 'realization', 'cargo_owner'
    ];

    public function shipNominations()
    {
        return $this->belongsTo(ShipNomination::class, 'ship_nomination_id', 'id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
