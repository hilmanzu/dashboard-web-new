<?php

namespace App\Console\Commands;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SyncAdminPermissions extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'permission:sync-admin-permissions';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Sync admin permission based on routes name';

  /**
   * Create a new command instance.
   *
   * @return void
   */
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * Execute the console command.
   *
   * @return int
   */
  public function handle()
  {
    $role = Role::where('name', 'admin')->first(); // hardcoded admin user id
    $permissions = Permission::pluck('id', 'id')->all();
    $role->syncPermissions($permissions);
    $this->info('Admin permissions synced successfully.');

    // set user_menus of admin to all menus
    // find admin user
    $admins = $role->users;
    foreach ($admins as $admin) {
      $menus = Menu::all();
      $menuIds = $menus->pluck('id')->all();
      $userMenus = $admin->userMenu;
      foreach ($userMenus as $userMenu) {
        $userMenu->sync($menuIds, $admin->id);
      }
      $this->info('Admin user menus synced successfully.');
    }
  }
}
