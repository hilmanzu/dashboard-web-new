<?php

namespace Database\Seeders;

use App\Models\MenuCategories;

use Illuminate\Database\Seeder;

class MenuCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MenuCategories::truncate();
        $menuCategories = array();
        $menuCategories[] = ["id" => 1, "name" => "Operational Commercial"];
        $menuCategories[] = ["id" => 2, "name" => "Survey Dan Keluhan"];
        $menuCategories[] = ["id" => 3, "name" => "Perhitungan"];
        $menuCategories[] = ["id" => 4, "name" => "Manajemen"];
        $menuCategories[] = ["id" => 5, "name" => "Database"];
        $query = MenuCategories::insert($menuCategories);
    }
}
