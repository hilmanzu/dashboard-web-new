<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UAG extends Model
{
  use HasFactory;

  protected $table = 'uag';

  protected $fillable = [
    'mmbtu',
  ];

  protected $casts = [
    'mmbtu' => 'float',
  ];

  public function masterSheet()
  {
    return $this->hasOne(MasterSheet::class);
  }
}
