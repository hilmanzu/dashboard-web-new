<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SendOut extends Model
{
  use HasFactory;

  protected $table = 'send_out';

  protected $fillable = [
    'total_mmbtu',
    'total_m3',
    'pgn_mmbtu',
    'pgn_m3',
    'pln_mmbtu',
    'pln_m3',
  ];

  protected $casts = [
    'total_mmbtu' => 'float',
    'total_m3' => 'float',
    'pgn_mmbtu' => 'float',
    'pgn_m3' => 'float',
    'pln_mmbtu' => 'float',
    'pln_m3' => 'float',
  ];

  public function masterSheet()
  {
    return $this->hasOne(MasterSheet::class);
  }
}
