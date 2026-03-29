<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $departements = array(
            array('origin_id' => '01','name' => 'Biro Hukum'),
            array('origin_id' => '02','name' => 'Pengembangan Bisnis'),
            array('origin_id' => '03','name' => 'K3PL'),
            array('origin_id' => '04','name' => 'Operasi Kelautan'),
            array('origin_id' => '05','name' => 'Operasi dan Pemeliharaan'),
            array('origin_id' => '06','name' => 'Enjiniring'),
            array('origin_id' => '07','name' => 'Transportasi LNG'),
            array('origin_id' => '08','name' => 'Pasokan dan Penjualan'),
            array('origin_id' => '09','name' => 'Akuntansi dan Anggaran'),
            array('origin_id' => '010','name' => 'Perbendaharaan dan Perpajakan'),
            array('origin_id' => '011','name' => 'Sumber Daya Manusia'),
            array('origin_id' => '012','name' => 'Logistik'),
            array('origin_id' => '013','name' => 'Layanan Umum'),
          );

          foreach($departements as $d) {
            $d['description'] = '';
            Department::create($d);
          }
    }
}
