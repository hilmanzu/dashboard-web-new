<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMenu extends Model
{
  use HasFactory;

  /**
   * The database table used by the model.
   *
   * @var string
   */
  protected $table = 'user_menus';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'user_id',
    'menu_id'
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function menu()
  {
    return $this->belongsTo(Menu::class)->with('category');
  }

  public function sync($menuIds, $userId)
  {
    $userMenus = UserMenu::where('user_id', $userId)->get();
    $userMenuIds = $userMenus->pluck('menu_id')->all();
    $menusToAttach = array_diff($menuIds, $userMenuIds);
    $menusToDetach = array_diff($userMenuIds, $menuIds);

    foreach ($menusToAttach as $menuId) {
      UserMenu::create([
        'user_id' => $userId,
        'menu_id' => $menuId
      ]);
    }

    foreach ($menusToDetach as $menuId) {
      $userMenu = UserMenu::where('user_id', $userId)->where('menu_id', $menuId)->first();
      $userMenu->delete();
    }
  }
}
