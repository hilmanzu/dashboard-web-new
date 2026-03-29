<?php

namespace App\Models;

use Carbon\Carbon;
use App\Imports\MasterSheetImport;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\MasterSheetMapping as EnumsMasterSheetMapping;

class MasterSheet extends Model
{
  use HasFactory;

  protected $table = 'master_sheet';

  protected $fillable = [
    'tank_inventory_id',
    'linepack_id',
    'send_out_id',
    'bog_id',
    'uag_id',
    'date'
  ];

  protected $appends = [
    'tank_1',
    'tank_2',
    'tank_3',
    'tank_4',
    'tanks',
  ];

  protected $casts = [
    'date' => 'date'
  ];

  public static function getLatestEntry()
  {
    return MasterSheet::with('tankInventory')->orderBy('id', 'desc')->whereHas('tankInventory', function ($query) {
      $query->where('total_m3', '!=', 0);
    })->first();
  }

  public static function getCumulativeOnMonth($month, $year)
  {
    $types = [
      "PGN" => "pgn_mmbtu",
      "PLN" => "pln_mmbtu",
    ];

    $masterSheets = MasterSheet::with('tankInventory')->whereMonth('date', $month)->whereYear('date', $year)->get();

    $result = [];

    foreach ($types as $partner => $column) {
      $result[$partner] = 0;

      foreach ($masterSheets as $masterSheet) {
        $result[$partner] += $masterSheet->sendOut->$column;
      }
    }

    // dd($result);
    return $result;
  }

  public static function getCumulativeEachMontOnYear($year)
  {
    $types = [
      "PGN" => "pgn_mmbtu",
      "PLN" => "pln_mmbtu",
    ];

    $first_month = MasterSheet::orderBy('date', 'asc')->whereYear('date', $year)->first()->date->format('m');
    $last_month = MasterSheet::orderBy('date', 'desc')->whereYear('date', $year)->first()->date->format('m');

    $result = [];

    foreach ($types as $partner => $column) {
      for ($month = $first_month; $month <= $last_month; $month++) {
        $result[(int) $month] = MasterSheet::getCumulativeOnMonth($month, $year);
      }
    }

    return $result;
  }

  public static function getCumulativeEachMonth()
  {
    $first_month = MasterSheet::orderBy('date', 'asc')->first()->date->format('m');
    $last_month = MasterSheet::orderBy('date', 'desc')->first()->date->format('m');

    $first_year = MasterSheet::orderBy('date', 'asc')->first()->date->format('Y');
    $last_year = MasterSheet::orderBy('date', 'desc')->first()->date->format('Y');

    $result = [];

    for ($year = $first_year; $year <= $last_year; $year++) {
      $result[$year] = [];

      for ($month = (($year == $first_year) ? $first_month : 1); $month <= (($year == $last_year) ? $last_month : 12); $month++) {
        $result[$year][(int) $month] = MasterSheet::getCumulativeOnMonth($month, $year);
      }
    }

    return $result;
  }

  public function getTank1Attribute()
  {
    return $this->tankInventory->liquid_m3_ct1 ?? 0;
  }

  public function getTank2Attribute()
  {
    return $this->tankInventory->liquid_m3_ct2 ?? 0;
  }

  public function getTank3Attribute()
  {
    return $this->tankInventory->liquid_m3_ct3 ?? 0;
  }

  public function getTank4Attribute()
  {
    return $this->tankInventory->liquid_m3_ct4 ?? 0;
  }

  public function getTanksAttribute()
  {
    return [
      'tank_1' => [
        'value' => $this->tank_1,
        'max' => 26524.360
      ],
      'tank_2' => [
        'value' => $this->tank_2,
        'max' => 47833.630
      ],
      'tank_3' => [
        'value' => $this->tank_3,
        'max' => 47830.265
      ],
      'tank_4' => [
        'value' => $this->tank_4,
        'max' => 47823.399
      ]
    ];
  }

  public function tankInventory()
  {
    return $this->belongsTo(TankInventory::class);
  }

  public function linepack()
  {
    return $this->belongsTo(Linepack::class);
  }

  public function sendOut()
  {
    return $this->belongsTo(SendOut::class);
  }

  public function bog()
  {
    return $this->belongsTo(BOG::class);
  }

  public function uag()
  {
    return $this->belongsTo(UAG::class);
  }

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

    $rowNumbers = MasterSheetImport::getRowRangeWhereNotEqualAndNull($rows["Mastersheet"], $settings[EnumsMasterSheetMapping::REMARK], "NOT BALANCED", 9);

    $values = MasterSheetImport::getRangeValues($settings, $rowNumbers, $rows["Mastersheet"]);
    $yesterday = Carbon::today()->subDay();
    $startDate = Carbon::createFromDate(1900, 1, 1);

    // Hitung selisih hari (format Excel biasanya +3 karena bug tahun kabisat 1900)
    $days = $startDate->diffInDays($yesterday) + 3;
    $lastRow = end($values);
    $lastValue = $lastRow["1"];
    if ($days != $lastValue) {
      array_pop($values);
    }


    foreach ($values as $value) {
      $tankInventoryColumns = EnumsMasterSheetMapping::getColumns(EnumsMasterSheetMapping::TANK_INVENTORY);
      $tankInventoryValues = [];
      $tankInventoryColumnsReal = [];

      $tankInventoryValues["id"] = $value[EnumsMasterSheetMapping::DATE];
      foreach ($tankInventoryColumns as $key) {
        $tankInventoryValues[$key['column']] = EnumsMasterSheetMapping::cast($key['value'], $value[$key['value']]);

        $tankInventoryColumnsReal[] = $key['column'];
      }

      TankInventory::upsert($tankInventoryValues, ['id'], $tankInventoryColumnsReal);

      $linepackColumns = EnumsMasterSheetMapping::getColumns(EnumsMasterSheetMapping::LINEPACK);
      $linepackValues = [];
      $linepackColumnsReal = [];

      $linepackValues["id"] = $value[EnumsMasterSheetMapping::DATE];
      foreach ($linepackColumns as $key) {
        $linepackValues[$key['column']] = EnumsMasterSheetMapping::cast($key['value'], $value[$key['value']]);

        $linepackColumnsReal[] = $key['column'];
      }

      Linepack::upsert($linepackValues, ['id'], $linepackColumnsReal);

      $sendOutColumns = EnumsMasterSheetMapping::getColumns(EnumsMasterSheetMapping::SEND_OUT);

      $sendOutValues = [];
      $sendOutColumnsReal = [];

      $sendOutValues["id"] = $value[EnumsMasterSheetMapping::DATE];
      foreach ($sendOutColumns as $key) {
        $sendOutValues[$key['column']] = EnumsMasterSheetMapping::cast($key['value'], $value[$key['value']]);

        $sendOutColumnsReal[] = $key['column'];
      }

      SendOut::upsert($sendOutValues, ['id'], $sendOutColumnsReal);

      $bogColumns = EnumsMasterSheetMapping::getColumns(EnumsMasterSheetMapping::BOG);

      $bogValues = [];

      $bogColumnsReal = [];

      $bogValues["id"] = $value[EnumsMasterSheetMapping::DATE];

      foreach ($bogColumns as $key) {
        $bogValues[$key['column']] = EnumsMasterSheetMapping::cast($key['value'], $value[$key['value']]);

        $bogColumnsReal[] = $key['column'];
      }

      BOG::upsert($bogValues, ['id'], $bogColumnsReal);

      $uagColumns = EnumsMasterSheetMapping::getColumns(EnumsMasterSheetMapping::UAG);

      $uagValues = [];

      $uagColumnsReal = [];

      $uagValues["id"] = $value[EnumsMasterSheetMapping::DATE];

      foreach ($uagColumns as $key) {
        $uagValues[$key['column']] = EnumsMasterSheetMapping::cast($key['value'], $value[$key['value']]);

        $uagColumnsReal[] = $key['column'];
      }

      UAG::upsert($uagValues, ['id'], $uagColumnsReal);

      $masterSheetValues = [];

      $masterSheetValues["id"] = $value[EnumsMasterSheetMapping::DATE];
      $masterSheetValues["tank_inventory_id"] = $value[EnumsMasterSheetMapping::DATE];
      $masterSheetValues["linepack_id"] = $value[EnumsMasterSheetMapping::DATE];
      $masterSheetValues["send_out_id"] = $value[EnumsMasterSheetMapping::DATE];
      $masterSheetValues["bog_id"] = $value[EnumsMasterSheetMapping::DATE];
      $masterSheetValues["uag_id"] = $value[EnumsMasterSheetMapping::DATE];

      $masterSheetValues["date"] = EnumsMasterSheetMapping::cast(EnumsMasterSheetMapping::DATE, $value[EnumsMasterSheetMapping::DATE]);

      MasterSheet::upsert($masterSheetValues, ['date'], ['tank_inventory_id', 'linepack_id', 'send_out_id', 'bog_id', 'uag_id', 'date']);
    }
  }
}
