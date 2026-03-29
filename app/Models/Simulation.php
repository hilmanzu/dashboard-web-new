<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Simulation extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'inventory_simulation';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'purpose',
        'pic',
        'template_name',
        'excel_url',
    ];

    protected static function booted()
    {
        static::creating(function ($simulation) {
           $simulation->created_by = Auth::id();
        });

        static::updating(function ($simulation) {
            $simulation->updated_by = Auth::id();
         });
    }

}
