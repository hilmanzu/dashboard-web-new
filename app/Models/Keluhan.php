<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
  protected $table = "keluhan";

  public function penanggung_jawab()
  {
      return $this->hasOne(Division::class, 'id', 'penanggung_jawab_id');
  }

  public function divisi_terkait()
  {
      return $this->hasOne(Division::class, 'id', 'divisi_terkait_id');
  }

  public function uploads_internal()
  {
      return $this->hasMany(KeluhanUpload::class, 'keluhan_id', 'id')->where('type', 0);
  }

  public function uploads_external()
  {
      return $this->hasMany(KeluhanUpload::class, 'keluhan_id', 'id')->where('type', 1);
  }
}
