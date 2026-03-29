<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipNomination extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'client_id', 'ship_id', 'ship_operator_id', 'ship_management_engineer_id', 'lng_supply_projection_id', 'request_type', 'quantity', 'density', 'signature_type', 'signature_url', 'additional_info', 'laytime_demurrage_id'
    ];


    public function client()
    {
        return $this->belongsTo(Company::class, 'client_id', 'id');
    }

    public function ship()
    {
        return $this->belongsTo(Ship::class);
    }

    public function shipOperator()
    {
        return $this->belongsTo(ShipOperator::class);
    }

    public function shipOwner()
    {
        return $this->belongsTo(ShipOwner::class);
    }

    public function shipManagementEngineer()
    {
        return $this->belongsTo(ShipManagementEngineer::class);
    }

    public function LNGSupplyProjection()
    {
        return $this->belongsTo(LNGSupplyProjection::class, 'lng_supply_projection_id', 'id');
    }

    public function LaytimeDemurrage()
    {
        return $this->belongsTo(LaytimeDemurrage::class, 'laytime_demurrage_id', 'id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    // protected $casts = [
    //     'created_at' => 'datetime:d-M-Y'
    // ];
}
