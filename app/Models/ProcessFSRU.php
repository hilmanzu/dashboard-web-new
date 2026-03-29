<?php

namespace App\Models;

use App\Traits\ModelReadOnly;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessFSRU extends Model
{
  use HasFactory, ModelReadOnly;
  protected $connection = 'mysql_simom';
  protected $table = 'process_fsru';

  protected $appends = [
    'ghv_conversion'
  ];

  public function getGhvConversionAttribute()
  {
    $lng_ghv = is_null($this->LNG_GHV) ? 0 : $this->LNG_GHV;
    $lng_density = is_null($this->LNG_Density) ? 0 : $this->LNG_Density;

    return number_format($lng_ghv * $lng_density, 2);
  }
}
