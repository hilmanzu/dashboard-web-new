<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Linepack extends Model
{
  use HasFactory;

  protected $table = 'linepack';

  protected $fillable = [
    'total_mmbtu',
    'pgn_mmbtu',
    'pln_mmbtu',
  ];

  protected $casts = [
    'total_mmbtu' => 'float',
    'pgn_mmbtu' => 'float',
    'pln_mmbtu' => 'float',
  ];

  public function masterSheet()
  {
    return $this->hasOne(MasterSheet::class);
  }
}
