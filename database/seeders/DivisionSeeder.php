<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $divisions = array(
            array('origin_id' => '01','name' => 'Biro Hukum'),
            array('origin_id' => '02','name' => 'Pengembangan Bisnis'),
            array('origin_id' => '03','name' => 'Satuan Pengawas Internal'),
            array('origin_id' => '04','name' => 'Komersial'),
            array('origin_id' => '05','name' => 'Operasi'),
            array('origin_id' => '06','name' => 'Enjiniring'),
            array('origin_id' => '07','name' => 'Keuangan'),
            array('origin_id' => '08','name' => 'Administrasi & Umum'),
            array('origin_id' => '09','name' => 'K3PL')
          );

          foreach($divisions as $d) {
            $d['description'] = '';
            Division::create($d);
          }

    }
}
