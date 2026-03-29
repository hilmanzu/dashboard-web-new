<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipManagementEngineer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'contact_name', 'telephone', 'handphone', 'fax', 'email'
    ];

    public function shipNominations()
    {
        return $this->hasMany(ShipNomination::class);
    }
}
