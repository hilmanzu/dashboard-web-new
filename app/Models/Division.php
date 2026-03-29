<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
  use HasFactory;

  /**
   * The database table used by the model.
   *
   * @var string
   */
  protected $table = 'divisions';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'name',
    'description',
    'origin_id'
  ];

  protected $appends = [
    'name_lowercase_nospace'
  ];

  public function getNameLowercaseNospaceAttribute()
  {
    return strtolower(str_replace(' ', '', $this->name));
  }

  public function userInfos()
  {
    return $this->hasMany(UserInfo::class, 'division_id', 'id');
  }

  public static function getIdFromName($name)
  {
    $data = Division::all();

    foreach ($data as $datum) {
      if ($datum->name_lowercase_nospace == strtolower(str_replace(' ', '', $name)))
        return $datum->id;
    }
  }

  public static function getIdsFromName($name){
    $data = Division::all();
    $ids = [];

    foreach ($data as $datum) {
        if ($datum->name_lowercase_nospace == strtolower(str_replace(' ', '', $name))) {
            $ids[] = $datum->id;
        }
    }

    return $ids;
  }
}
