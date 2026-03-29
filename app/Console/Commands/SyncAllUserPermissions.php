<?php

namespace App\Console\Commands;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SyncAllUserPermissions extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'permission:sync-all-user-permissions';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Sync all user permission based on its access menu';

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
    $allUsers = User::all();

    foreach ($allUsers as $user) {
      //revoke all permissions
      $user->syncPermissions();

      $mustAllowedRoutes = ['dashboard', 'account', 'notification', 'forgotPassword'];
      foreach ($user->userMenu as $userMenu) {
        $menu = Menu::findOrFail($userMenu->menu_id);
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
    }

    $this->info('User permissions synced successfully.');
  }
}
