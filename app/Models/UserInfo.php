<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class UserInfo extends Model
{
  use HasFactory;

  const TYPE_INTERNAL = 1;
  const TYPE_EXTERNAL = 2;

  const STATUS_INACTIVE = 0;
  const STATUS_ACTIVE = 1;

  /**
   * The database table used by the model.
   *
   * @var string
   */
  protected $table = 'user_infos';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'name',
    'description',
    'status'
  ];

  public static function getTypes()
  {
    return [
      self::TYPE_INTERNAL => "internal",
      self::TYPE_EXTERNAL => "external",
    ];
  }

  /**
   * Get the user model
   */
  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function position()
  {
    return $this->belongsTo(Position::class, 'position_id', 'id');
  }

  public function department()
  {
    return $this->belongsTo(Department::class, 'department_id', 'id');
  }

  public function division()
  {
    return $this->belongsTo(Division::class, 'division_id', 'id');
  }

  public function duty()
  {
    return $this->belongsTo(Duty::class, 'duty_id', 'id');
  }

  public function role()
  {
    return $this->belongsTo(Role::class, 'type', 'id');
  }

  public function getExternalAttributes()
  {
    return json_decode($this->external_attributes);
  }
}
