<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
  use HasFactory;

  protected $appends = [
    'name_lowercase_nospace'
  ];

  public function getNameLowercaseNospaceAttribute()
  {
    return strtolower(str_replace(' ', '', $this->name));
  }

  public static function getIdFromName($name)
  {
    $data = Company::all();

    foreach ($data as $datum) {
      if ($datum->name_lowercase_nospace == strtolower(str_replace(' ', '', $name)))
        return $datum->id;
    }
  }

  public static function getUniqueName() {
    $data = Company::all();
    return $data->unique('name');
  }
}
