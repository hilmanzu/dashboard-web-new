<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TankInventory extends Model
{
  use HasFactory;

  protected $table = 'tank_inventory';

  protected $fillable = [
    'total_m3',
    'total_mmbtu',
    'liquid_m3_ct1',
    'liquid_m3_ct2',
    'liquid_m3_ct3',
    'liquid_m3_ct4',
    'pgn_m3',
    'pgn_mmbtu',
    'pln_m3',
    'pln_mmbtu',
  ];

  protected $casts = [
    'total_m3' => 'float',
    'total_mmbtu' => 'float',
    'liquid_m3_ct1' => 'float',
    'liquid_m3_ct2' => 'float',
    'liquid_m3_ct3' => 'float',
    'liquid_m3_ct4' => 'float',
    'pgn_m3' => 'float',
    'pgn_mmbtu' => 'float',
    'pln_m3' => 'float',
    'pln_mmbtu' => 'float',
  ];

  public function masterSheet()
  {
    return $this->hasOne(MasterSheet::class);
  }
}
