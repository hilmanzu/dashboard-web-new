<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    Menu::truncate();

    $menus = array();
    $menus[] = ['name' => 'Dashboard', 'order' => 1, 'show_status' => 0, 'only_internal' => 0, 'routes' => 'dashboard', 'icon' => 'ti-home', "category_id" => 0];
    $menus[] = ['name' => 'Proyeksi Pasokan', 'order' => 2, 'show_status' => 1, 'only_internal' => 0, 'routes' => 'lngSupplyProjection', 'icon' => 'ti-report-search', "category_id" => 1];
    $menus[] = ['name' => 'Ship Nomination', 'order' => 3, 'show_status' => 1, 'only_internal' => 0, 'routes' => 'shipNomination', 'icon' => 'ti-ship', "category_id" => 1];
    $menus[] = ['name' => 'Laytime dan Demurrage', 'order' => 4, 'show_status' => 1, 'only_internal' => 0, 'routes' => 'laytimeDemurrage', 'icon' => 'ti-clock', "category_id" => 1];
    $menus[] = ['name' => 'Nominasi LNG', 'order' => 5, 'show_status' => 1, 'only_internal' => 0, 'routes' => 'lngNomination', 'icon' => 'ti-report', "category_id" => 1];
    $menus[] = ['name' => 'Survey Kepuasan', 'order' => 6, 'show_status' => 1, 'only_internal' => 0, 'routes' => 'survey', 'icon' => 'ti-clipboard-text', "category_id" => 2];
    $menus[] = ['name' => 'Keluhan Pelanggan', 'order' => 7, 'show_status' => 1, 'only_internal' => 0, 'routes' => 'keluhan', 'icon' => 'ti-inbox', "category_id" => 2];
    $menus[] = ['name' => 'Operation Database', 'order' => 8, 'show_status' => 1, 'only_internal' => 1, 'routes' => 'databaseOperation', 'icon' => 'ti-database', "category_id" => 5];
    $menus[] = ['name' => 'Administrasi Kontrak', 'order' => 11, 'show_status' => 1, 'only_internal' => 1, 'routes' => 'administration', 'icon' => 'ti-file-description', "category_id" => 5];
    $menus[] = ['name' => 'Simulasi Inventory', 'order' => 14, 'show_status' => 1, 'only_internal' => 1, 'routes' => 'simulation', 'icon' => 'ti-calculator', "category_id" => 3];
    $menus[] = ['name' => 'Manajemen Pengguna', 'order' => 15, 'show_status' => 1, 'only_internal' => 1, 'routes' => 'users', 'icon' => 'ti-user', "category_id" => 4];
    $menus[] = ['name' => 'Material Menu', 'order' => 10, 'show_status' => 1, 'only_internal' => 1, 'routes' => 'materialmenu', 'icon' => 'ti-box', "category_id" => 5];
    $menus[] = ['name' => 'Dokumen Acuan Kerja', 'order' => 12, 'show_status' => 1, 'only_internal' => 1, 'routes' => 'workReference', 'icon' => 'ti-file-info', "category_id" => 5];
    $menus[] = ['name' => 'Laytime Formula', 'order' => 13, 'show_status' => 0, 'only_internal' => 1, 'routes' => 'laytimeFormula', 'icon' => 'ti-file-info', "category_id" => 1];
    $menus[] = ['name' => 'Master Sheet Database', 'order' => 9, 'show_status' => 1, 'only_internal' => 1, 'routes' => 'databaseMasterSheet', 'icon' => 'ti-file-spreadsheet', "category_id" => 5];
    $query = Menu::insert($menus);
  }
}
