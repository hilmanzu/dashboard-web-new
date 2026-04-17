<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
  use HasApiTokens, HasFactory, Notifiable, HasRoles;

  /**
   * Get the identifier that will be stored in the subject claim of the JWT.
   *
   * @return mixed
   */
  public function getJWTIdentifier()
  {
      return $this->getKey();
  }

  /**
   * Return a key value array, containing any custom claims to be added to the JWT.
   *
   * @return array
   */
  public function getJWTCustomClaims()
  {
      return [];
  }

  /**
   * The database table used by the model.
   *
   * @var string
   */
  protected $table = 'users';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'name',
    'email',
    'password',
    'first_name',
    'last_name',
    'profile_picture',
    'signature',
    'company_id'
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'email_verified_at' => 'datetime',
  ];

  /**
   * Always encrypt password when it is updated.
   *
   * @param $value
   * @return string
   */
  public function setPasswordAttribute($value)
  {
    $this->attributes['password'] = bcrypt($value);
  }

  /**
   * Get the user info model
   */
  public function userInfo()
  {
    return $this->hasOne(UserInfo::class);
  }

  /**
   * Get the UserMenu info model
   */
  public function userMenu()
  {
    return $this->hasMany(UserMenu::class, 'user_id');
  }

  public function company()
  {
    return $this->hasOne(Company::class, 'id', 'company_id');
  }

  /**
   * Get the user microsoft oauth model
   */
  public function userMicrosoftOAuth()
  {
    return $this->hasOne(UserMicrosoftOAuth::class);
  }

  public function createWholeUser(Request $request)
  {
    try {
      DB::beginTransaction();
      $this->first_name = $request->first_name;
      $this->last_name = $request->last_name;

      $this->name = $request->first_name . ' ' . $request->last_name;

      $this->email = $request->email;
      $this->password = $request->password;

      if ($request->type == 2) { //if external
        if ($request->select_company == 'new') {
          $company = new Company();
          $company->name = $request->duty;
          $company->phone = $request->company_phone;
          $company->email = $request->company_email;
          $company->save();

          $this->company_id = $company->id;
        } else {
          $this->company_id = $request->company;
        }
      } else {
        $this->company_id = 1;
      }

      $this->save();

      for ($i = 0; $i < count($request->dashboardAccess); $i++) {
        $dashbordAccess = new DashboardAccess();
        $dashbordAccess->user_id = $this->id;
        $dashbordAccess->access_name = $request->dashboardAccess[$i];
        $dashbordAccess->save();
      }

      $userInfo = new UserInfo();
      $userInfo->user_id = $this->id;
      $userInfo->phone_number = $request->phone_number;
      $userInfo->address = $request->address;
      $userInfo->type = $request->type;
      $userInfo->status = 1;

      if ($userInfo->type == UserInfo::TYPE_INTERNAL) {

        $userInfo->duty_id = $request->duty_id;
        $userInfo->division_id = $request->division_id;
        $userInfo->department_id = $request->department_id;
      } else {
        $attributes = [];
        $attributes['duty'] = $request->duty;
        $attributes['division'] = $request->division;
        $attributes['department'] = $request->department;

        $userInfo->external_attributes = json_encode($attributes);
      }

      if ($userInfo->save()) {
        if ($request->has('menu')) {
          // set menu and permissions
          $this->saveUserMenu($this, $request);
          $this->setPermissions($this, $request);
        }
        DB::commit();
        return true;
      }
    } catch (\Throwable $th) {
      // dd($th);
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Create user failed."]);
    }
  }

  private function saveUserMenu($user, $request)
  {
    //delete all existing before insert the new one
    UserMenu::where('user_id', $user->id)->delete();

    foreach ($request->menu as $menuId) {
      $userMenu = new UserMenu();
      $userMenu->user_id = $user->id;
      $userMenu->menu_id = $menuId;

      $userMenu->save();
    }
  }

  private function setPermissions($user, $request)
  {
    //revoke all permissions
    $user->syncPermissions();

    $mustAllowedRoutes = ['dashboard', 'account', 'notification', 'forgotPassword'];
    foreach ($request->menu as $id) {
      $menu = Menu::findOrFail($id);
      foreach (explode(',', $menu->routes) as $name) {
        $routes[] = $name;
      }
    }

    foreach ($mustAllowedRoutes as $index) {
      $routes[] = $index;
    }



    $permissions = Permission::limit(PHP_INT_MAX);
    foreach ($routes as $route) {
      $permissions->orWhere('name', 'like', '%' . $route . '.%');
    }
    $user->givePermissionTo($permissions->pluck('name')->toArray());

    //internal diwajibkan punya akses ini untuk keperluan dashboard
    if ($user->userInfo->type == 1) {
      $user->givePermissionTo('lngSupplyProjection.index');
      $user->givePermissionTo('laytimeDemurrage.index');
      $user->givePermissionTo('administration.index');
    }
    if ($user->userInfo->type == 2 && $user->can('lngSupplyProjection.index')) {
      $user->givePermissionTo('laytimeDemurrage.index');
      $user->givePermissionTo('lngNomination.index');
    }
  }

  public function updateUserInfo($request, $isFromAccountInfo = false)
  {
    try {
      DB::beginTransaction();
      $this->first_name = $request->first_name;
      $this->last_name = $request->last_name;
      $this->name = $request->first_name . ' ' . $request->last_name;

      $this->save();

      $userInfo = UserInfo::where('user_id', $this->id)->first();
      $userInfo->phone_number = $request->phone_number;
      $userInfo->address = $request->address;
      $userInfo->type = $request->type;

      if ($userInfo->type == UserInfo::TYPE_INTERNAL) {

        $userInfo->duty_id = $request->duty_id;
        $userInfo->division_id = $request->division_id;
        $userInfo->department_id = $request->department_id;
      } else {
        if (!$isFromAccountInfo) {
          $attributes = [];
          $attributes['duty'] = $request->duty;
          $attributes['division'] = $request->division;
          $attributes['department'] = $request->department;

          $userInfo->external_attributes = json_encode($attributes);
        }
      }

      if ($userInfo->save()) {
        DB::commit();
        return true;
      }
    } catch (\Throwable $th) {
      dd($th);
      DB::rollBack();
      return false;
      // return redirect()->back()->with(['title' => "Gagal", 'error' => "Update user failed."]);
    }
  }

  public function updateUserAccount($request)
  {
    try {
      DB::beginTransaction();

      $this->email = $request->email;
      if ($request->password != null || $request->password != "") {
        $this->password = $request->password;
      }

      DashboardAccess::where('user_id', $this->id)->delete();

      for ($i = 0; $i < count($request->dashboardAccess); $i++) {
        $dashbordAccess = new DashboardAccess();
        $dashbordAccess->user_id = $this->id;
        $dashbordAccess->access_name = $request->dashboardAccess[$i];
        $dashbordAccess->save();
      }

      if ($this->save()) {
        if ($request->has('menu')) {
          // set menu and permissions
          $this->saveUserMenu($this, $request);
          $this->setPermissions($this, $request);
        }
        DB::commit();
        return true;
      }
    } catch (\Throwable $th) {
      DB::rollBack();
      return false;
    }
  }

  public function setUserStatus($isActive)
  {
    $userInfo = UserInfo::where('user_id', $this->id)->first();
    $userInfo->status = $isActive;
    return $userInfo->save();
  }

  public function deleteUser($isActive)
  {
    return $this->delete();
  }

  public function isAdmin()
  {
    return $this->roles->pluck('name')->contains('admin');
  }

  public function isDirekturUtama()
  {
    return ($this->userInfo->duty_id == 1 || $this->userInfo->duty_id == 2 || $this->userInfo->duty_id == 3) && !$this->userInfo->division_id && !$this->userInfo->department_id;
  }

  public function dashboardAccess()
  {
    return $this->hasMany(DashboardAccess::class, 'user_id', 'id');
  }

  public static function isUserExist($email)
  {
    return User::where('email', $email)->first();
  }

  public static function import($userLists, $type_id)
  {
    DB::beginTransaction();
    try {
      foreach ($userLists as $user) {
        $newUser = new User();
        $newUserInfo = new UserInfo();
        if ($type_id == 1) {
          $first_name = $user[0];
          $last_name = $user[1];
          $phone = $user[2];
          $alamat = $user[3];
          $jabatan = $user[4];
          $divisi = $user[5];
          $departemen = $user[6];
          $email = $user[7];
          $password = $user[8];

          // check if user with email existed
          $user = User::where('email', $email)->first();

          if ($user) {
            continue;
          }

          $newUser->first_name = $first_name;
          $newUser->last_name = $last_name;
          $newUser->name = $first_name . ' ' . $last_name;
          $newUser->email = $email;
          $newUser->company_id = 1;
          $newUser->password = $password;

          $newUser->save();

          $newUserInfo->user_id = $newUser->id;
          $newUserInfo->phone_number = $phone;
          $newUserInfo->address = $alamat;
          $newUserInfo->type = 1;
          $newUserInfo->status = 1;
          $newUserInfo->duty_id = Duty::getIdFromName($jabatan);
          $newUserInfo->division_id = Division::getIdFromName($divisi);
          $newUserInfo->department_id = Department::getIdFromName($departemen);

          $newUserInfo->save();
        } else {
          $first_name = $user[0];
          $last_name = $user[1];
          $phone = $user[2];
          $alamat = $user[3];
          $perusahaan = $user[4];
          $divisi = $user[5];
          $departemen = $user[6];
          $telepon_perusahaan = $user[7];
          $email_perusahaan = $user[8];
          $email_pengguna = $user[9];
          $password = $user[10];

          $user = User::where('email', $email_pengguna)->first();

          if ($user) {
            continue;
          }

          if (Company::getIdFromName($perusahaan) == null) {
            $newCompany = new Company();
            $newCompany->name = $perusahaan;
            $newCompany->phone = $telepon_perusahaan;
            $newCompany->email = $email_perusahaan;
            $newCompany->save();
          }

          $newUser->first_name = $first_name;
          $newUser->last_name = $last_name;
          $newUser->name = $first_name . ' ' . $last_name;
          $newUser->email = $email_pengguna;
          $newUser->company_id = Company::getIdFromName($perusahaan) ?? $newCompany->id;
          $newUser->password = $password;

          $newUser->save();

          $newUserInfo->user_id = $newUser->id;
          $newUserInfo->phone_number = $phone;
          $newUserInfo->address = $alamat;
          $newUserInfo->type = 2;
          $newUserInfo->status = 1;
          $newUserInfo->external_attributes = json_encode([
            'duty' => $perusahaan,
            'division' => $divisi,
            'department' => $departemen
          ]);
          $newUserInfo->phone_number = $telepon_perusahaan;

          $newUserInfo->save();
        }

        $mustAllowedRoutes = ['dashboard', 'account', 'notification', 'forgotPassword'];
        $routes = [];

        foreach ($mustAllowedRoutes as $value) {
          $routes[] = $value;
        }

        $permissions = Permission::limit(PHP_INT_MAX);
        foreach ($routes as $route) {
          $permissions->orWhere('name', 'like', '%' . $route . '.%');
        }
        $newUser->givePermissionTo($permissions->pluck('name')->toArray());
      }
    } catch (\Throwable $th) {
      DB::rollBack();
      throw $th;
    } finally {
      DB::commit();
    }
  }
}
