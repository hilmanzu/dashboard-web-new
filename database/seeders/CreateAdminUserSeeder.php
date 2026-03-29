<?php

namespace Database\Seeders;

use App;
use App\Models\Menu;
use App\Models\User;
use App\Models\UserInfo;
use App\Models\UserMenu;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    private function randomPassword() {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }

    public function run()
    {
        $company = Company::create(['name' => 'PGN LNG', 'phone' => "+6221 - 29037505 / 29073266 / 29073267", 'email' => 'info@pgnlng.co.id']);

        $password = '';

        if (App::environment(['local', 'staging'])) {
          $password = 'admin123';
        } else if(App::environment('production')) {
          $password = $this->randomPassword();
        } else {
          $this->command->error('Jenis Environment Salah');
          return ;
        }
        $this->command->info('Password Admin : ' . $password);

        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' =>  $password,
            'first_name' => 'Admin',
            'last_name' => 'Admin',
            'company_id' => $company->id
        ]);

        $role = Role::create(['name' => 'admin']);

        $permissions = Permission::pluck('id', 'id')->all();

        $role->syncPermissions($permissions);

        $user->assignRole([$role->id]);

        UserInfo::create([
            'user_id' => $user->id,
            'phone_number' => '00000000000',
            'address' => 'admin',
            'type' => 3,
            'status' => 1,
        ]);

        //delete all existing before insert the new one
        UserMenu::where('user_id', $user->id)->delete();
        $allMenus = Menu::get();

        foreach ($allMenus as $menu) {
            $userMenu = new UserMenu();
            $userMenu->user_id = $user->id;
            $userMenu->menu_id = $menu->id;
            $userMenu->save();
        }

    }
}
