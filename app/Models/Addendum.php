<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Addendum extends Model
{
    use HasFactory;

    protected $table = 'addendums';

    protected $fillable = [
        'administration_id',
        'addendum_date',
        'description'
    ];

    public function administration()
    {
        return $this->hasMany(Administration::class);
    }

    public function documents()
    {
        return $this->hasMany(AddendumDocument::class, 'addendum_id', 'id');
    }
}
