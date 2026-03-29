<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   *
   * @return void
   */
  public function run()
  {
    $this->call(DutiesSeeder::class);
    $this->call(PositionSeeder::class);
    $this->call(DivisionSeeder::class);
    $this->call(DepartmentSeeder::class);
    $this->call(MenuSeeder::class);
    $this->call(MenuCategoriesSeeder::class);
    $this->call(RoleSeeder::class);
    $this->call(CreateAdminUserSeeder::class);
    $this->call(CreateSampleInternalAndExternalUserSeeder::class);
    $this->call(DefaultSurveySeeder::class);
    $this->call(MasterSheetMappingSeeder::class);
  }
}
