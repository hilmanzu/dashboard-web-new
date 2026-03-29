<?php

namespace Database\Seeders;

use App\Models\MasterSheetMapping;
use Illuminate\Database\Seeder;

class MasterSheetMappingSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    $mappings = array(
      array('id' => 1,  'excel_column' =>  'D',  'database_table' =>  'master_sheet',   'database_column' =>  'date'),
      array('id' => 2,  'excel_column' =>  'E',  'database_table' =>  'tank_inventory', 'database_column' =>  'total_m3'),
      array('id' => 3,  'excel_column' =>  'F',  'database_table' =>  'tank_inventory', 'database_column' =>  'total_mmbtu'),
      array('id' => 4,  'excel_column' =>  'O',  'database_table' =>  'tank_inventory', 'database_column' =>  'liquid_m3_ct1'),
      array('id' => 5,  'excel_column' =>  'P',  'database_table' =>  'tank_inventory', 'database_column' =>  'liquid_m3_ct2'),
      array('id' => 6,  'excel_column' =>  'Q',  'database_table' =>  'tank_inventory', 'database_column' =>  'liquid_m3_ct3'),
      array('id' => 7,  'excel_column' =>  'R',  'database_table' =>  'tank_inventory', 'database_column' =>  'liquid_m3_ct4'),
      array('id' => 8,  'excel_column' =>  'W',  'database_table' =>  'tank_inventory', 'database_column' =>  'pgn_m3'),
      array('id' => 9,  'excel_column' =>  'X',  'database_table' =>  'tank_inventory', 'database_column' =>  'pgn_mmbtu'),
      array('id' => 10, 'excel_column' =>  'AC', 'database_table' =>  'tank_inventory', 'database_column' =>  'pln_m3'),
      array('id' => 11, 'excel_column' =>  'AD', 'database_table' =>  'tank_inventory', 'database_column' =>  'pln_mmbtu'),
      array('id' => 12, 'excel_column' =>  'AN', 'database_table' =>  'linepack',       'database_column' =>  'total_mmbtu'),
      array('id' => 13, 'excel_column' =>  'AP', 'database_table' =>  'linepack',       'database_column' =>  'pgn_mmbtu'),
      array('id' => 14, 'excel_column' =>  'AR', 'database_table' =>  'linepack',       'database_column' =>  'pln_mmbtu'),
      array('id' => 15, 'excel_column' =>  'BE', 'database_table' =>  'send_out',       'database_column' =>  'total_m3'),
      array('id' => 16, 'excel_column' =>  'BH', 'database_table' =>  'send_out',       'database_column' =>  'total_mmbtu'),
      array('id' => 17, 'excel_column' =>  'BQ', 'database_table' =>  'send_out',       'database_column' =>  'pgn_m3'),
      array('id' => 18, 'excel_column' =>  'BO', 'database_table' =>  'send_out',       'database_column' =>  'pgn_mmbtu'),
      array('id' => 19, 'excel_column' =>  'BZ', 'database_table' =>  'send_out',       'database_column' =>  'pln_m3'),
      array('id' => 20, 'excel_column' =>  'BX', 'database_table' =>  'send_out',       'database_column' =>  'pln_mmbtu'),
      array('id' => 21, 'excel_column' =>  'CB', 'database_table' =>  'bog',            'database_column' =>  'total_m3'),
      array('id' => 22, 'excel_column' =>  'CC', 'database_table' =>  'bog',            'database_column' =>  'total_mmbtu'),
      array('id' => 23, 'excel_column' =>  'CD', 'database_table' =>  'bog',            'database_column' =>  'total_percentage'),
      array('id' => 24, 'excel_column' =>  'CE', 'database_table' =>  'bog',            'database_column' =>  'pgn_m3'),
      array('id' => 25, 'excel_column' =>  'CF', 'database_table' =>  'bog',            'database_column' =>  'pgn_mmbtu'),
      array('id' => 26, 'excel_column' =>  'CG', 'database_table' =>  'bog',            'database_column' =>  'pgn_percentage'),
      array('id' => 27, 'excel_column' =>  'CJ', 'database_table' =>  'bog',            'database_column' =>  'pln_m3'),
      array('id' => 28, 'excel_column' =>  'CK', 'database_table' =>  'bog',            'database_column' =>  'pln_mmbtu'),
      array('id' => 29, 'excel_column' =>  'CL', 'database_table' =>  'bog',            'database_column' =>  'pln_percentage'),
      array('id' => 30, 'excel_column' =>  'CO', 'database_table' =>  'uag',            'database_column' =>  'mmbtu'),
      array('id' => 69, 'excel_column' =>  'B',  'database_table' =>  '',               'database_column' =>  ''),
    );

    foreach ($mappings as $map) {
      MasterSheetMapping::upsert($map, ['id'], ['excel_column', 'database_table', 'database_column']);
    }
  }
}
