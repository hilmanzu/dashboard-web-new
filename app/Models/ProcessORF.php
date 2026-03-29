<?php

namespace App\Models;

use App\Traits\ModelReadOnly;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessORF extends Model
{
  use HasFactory, ModelReadOnly;
  protected $connection = 'mysql_simom';
  protected $table = 'process_orf';
}
