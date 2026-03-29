<?php

namespace Database\Seeders;

use App\Models\Duty;
use Illuminate\Database\Seeder;

class DutiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $duties = array(
            array('origin_id' => '01','name' => 'Direktur Utama','order' => '1'),
            array('origin_id' => '02','name' => 'Direktur Komersial','order' => '2'),
            array('origin_id' => '03','name' => 'Direktur Keuangan & Dukungan Bisnis','order' => '3'),
            array('origin_id' => '04','name' => 'Kepala Divisi','order' => '4'),
            array('origin_id' => '05','name' => 'Kepala Departemen','order' => '5'),
            array('origin_id' => '06','name' => 'Supervisor','order' => '6'),
            array('origin_id' => '07','name' => 'Senior Staff','order' => '7'),
            array('origin_id' => '08','name' => 'Staff','order' => '8'),
            array('origin_id' => '09','name' => 'Assistant Manager','order' => '9')
          );

          foreach($duties as $d) {
            $d['description'] = '';
            Duty::create($d);
          }
    }
}
