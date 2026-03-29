<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Administration extends Model
{
    use HasFactory;

    protected $table = 'administrations';


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'contract_name',
        'division_id',
        'mitra_name',
        'category_name',
        'description',
        'start_date',
        'end_date'
    ];

    public function addendums()
    {
        return $this->hasMany(Addendum::class);
    }

    public function users()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function documents()
    {
        return $this->hasMany(AdministrationDocument::class, 'administration_id', 'id');
    }

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id', 'id');
    }
}
