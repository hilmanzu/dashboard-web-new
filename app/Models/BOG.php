<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BOG extends Model
{
  use HasFactory;

  protected $table = 'bog';

  protected $fillable = [
    'total_mmbtu',
    'total_m3',
    'total_percentage',
    'pgn_mmbtu',
    'pgn_m3',
    'pgn_percentage',
    'pln_mmbtu',
    'pln_m3',
    'pln_percentage',
  ];

  protected $casts = [
    'total_mmbtu' => 'float',
    'total_m3' => 'float',
    'total_percentage' => 'float',
    'pgn_mmbtu' => 'float',
    'pgn_m3' => 'float',
    'pgn_percentage' => 'float',
    'pln_mmbtu' => 'float',
    'pln_m3' => 'float',
    'pln_percentage' => 'float',
  ];

  public function masterSheet()
  {
    return $this->hasOne(MasterSheet::class);
  }
}
