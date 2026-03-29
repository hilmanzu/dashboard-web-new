<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
  use HasFactory;

  /**
   * The database table used by the model.
   *
   * @var string
   */
  protected $table = 'departments';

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

  /**
   * Get the division model
   */
  public function division()
  {
    return $this->belongsTo(Division::class);
  }

  public function userInfos()
  {
    return $this->hasMany(UserInfo::class, 'id', 'department_id');
  }

  public static function getIdFromName($name)
  {
    $data = Department::all();

    foreach ($data as $datum) {
      if ($datum->name_lowercase_nospace == strtolower(str_replace(' ', '', $name)))
        return $datum->id;
    }
  }
}
