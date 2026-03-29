<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialMenu extends Model
{
    use HasFactory;

    protected $table = "material_menu";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'material_name','category','currency','brand','unit','vendor', 'material_specification', 'material_code', 'material_price', 'quotation_date', 'document'
    ];

}
