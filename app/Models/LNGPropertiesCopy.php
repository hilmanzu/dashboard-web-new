<?php

namespace App\Models;

use App\Enums\MasterSheetMapping as EnumsMasterSheetMapping;
use App\Imports\MasterSheetImport;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;

class LNGProperties extends Model
{
  use HasFactory;

  protected $table = 'lng_properties';

  protected $fillable = [
    'start_date',
    'end_date',
    'publisher',
    'lng_source',
    'mix_properties_caloric_value',
  ];

  protected $dates = [
    'start_date',
    'end_date',
  ];

  // public static function import()
  // {
  // try {
  // $date = $this->parseDate('14-Jul-18');
  // echo $date->toDateString(); // Output: 2018-07-14

  // $date = $this->parseDate('24 Juli 2018');
  // echo $date->toDateString(); // Output: 2018-07-24

  // $dateRange = $this->parseDate('20-22 October 2018');
  // echo $dateRange['start']->toDateString(); // Output: 2018-10-20
  // echo $dateRange['end']->toDateString();   // Output: 2018-10-22

  // $dateRange = $this->parseDate('27 Feb-2 Mar 2021');
  // echo $dateRange['start']->toDateString(); // Output: 2021-02-27
  // echo $dateRange['end']->toDateString();   // Output: 2021-03-02

  //   $dateRange = $this->parseDate('29-1 Juli 2024');
  //   echo $dateRange['start']->toDateString(); // Output: 2024-06-29
  //   echo $dateRange['end']->toDateString();   // Output: 2024-07-01
  // } catch (InvalidFormatException $e) {
  //   echo $e->getMessage();
  // }
  // }

  public static function import($filePath)
  {
    $rows = Excel::toArray(new MasterSheetImport(), $filePath);

    $options = MasterSheetMapping::all();

    if (count($options) == 0) {
      throw new \Exception("Silahkan setting kolom excel terlebih dahulu");
    }

    $settings = [];
    $setting_model = MasterSheetMapping::all();

    $validValues = EnumsMasterSheetMapping::getValidValues();

    foreach ($setting_model as $setting) {
      if (!in_array($setting->id, $validValues)) {
        continue;
      }

      $settings[$setting->id] = $setting->excel_column;
    }

    $rowNumbers = MasterSheetImport::getRowRangeWhereNotNull($rows["LNG PROPERTIES"], $settings[EnumsMasterSheetMapping::LNG_PROPERTIES_START_DATE], 10);

    $values = MasterSheetImport::getRangeValues($settings, $rowNumbers, $rows["LNG PROPERTIES"]);

    foreach ($values as $value) {
      $lngPropertiesColumns = EnumsMasterSheetMapping::getColumns(EnumsMasterSheetMapping::LNG_PROPERTIES);
      $lngPropertiesValues = [];
      $lngPropertiesColumnsReal = [];

      foreach ($lngPropertiesColumns as $key) {
        $lngPropertiesValues[$key['column']] = EnumsMasterSheetMapping::cast($key['value'], $value[$key['value']]);

        $lngPropertiesColumnsReal[] = $key['column'];
      }

      LNGProperties::upsert($lngPropertiesValues, ['start_date', 'end_date'], $lngPropertiesColumnsReal);
    }
  }
}
