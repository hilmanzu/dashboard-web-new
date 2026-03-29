<?php

namespace App\Models;

use App\Enums\DemurrageFormula;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class LaytimeDemurrage extends Model
{
  use HasFactory;

  protected $table = 'laytime_demurrage';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'ship_nomination_id',
    'sts_start_time',
    'sts_end_time',
    'tank_condition',
    'gross_volume',
    'net_energy',
    'laytime_formula_id',
  ];

  protected $appends = [
    'demurrage_calculated',
    'berthing',
    'completed_disconnection_of_hose',
    'unloading_time',
    'sts_time',
  ];

  public function shipNomination()
  {
    return $this->belongsTo(ShipNomination::class, 'ship_nomination_id', 'id');
  }

  public function files()
  {
    return $this->hasMany(LaytimeDemurrageFile::class, 'laytime_id', 'id');
  }

  public function laytimeFormula()
  {
    return $this->belongsTo(LaytimeFormula::class, 'laytime_formula_id', 'id');
  }

  public function getDemurrageCalculatedAttribute()
  {
    if (!is_null($this->laytimeFormula))
      return $this->laytimeFormula->calculate($this);
    else
      return (new LaytimeFormula())->calculate($this);
  }

  public function getBerthingAttribute()
  {
    return $this->getActualTime($this->all_fast, $this->berthing_time);
  }

  public function getUnloadingTimeAttribute()
  {
    return $this->getActualTime($this->commenced_discharge_of_cargo, $this->completed_discharge_of_cargo);
  }

  public function getStsTimeAttribute()
  {
    return $this->getActualTime($this->pilot_on_board, $this->vessel_sailed);
  }

  public function getCompletedDisconnectionOfHoseAttribute()
  {
    return ($this->completed_disconnection_of_liquid_hose > $this->completed_disconnection_of_vapor_hose) ? $this->completed_disconnection_of_liquid_hose : $this->completed_disconnection_of_vapor_hose;
  }

  public function getActualTime($start, $end)
  {
    $start = new Carbon($start);
    $end = new Carbon($end);

    $hh = $end->diffInHours($start);
    $mm = $end->diffInMinutes($start) % 60;

    $decimalHours = number_format($end->diffInMinutes($start) / 60, 2, '.', '');

    return [
      'Actual Time' => [
        'HH' => str_pad($hh, 2, '0', STR_PAD_LEFT),
        'MM' => str_pad($mm, 2, '0', STR_PAD_LEFT),
        'Decimal Hours' => $decimalHours,
      ],
    ];
  }

  public static function getAllowedColumnForLaytimeFormula($options = false): array
  {
    $columns = Schema::getColumnListing((new self)->getTable());
    $virtualColumns = (new self)->appends;

    $columns = array_merge($columns, $virtualColumns);

    // remove columns that are not allowed for laytime formula
    // id, ship_nomination_id, created_at, updated_at, sts_start_time, sts_end_time, tank_condition, gross_volume, net_energy, laytime_formula_id, is_demurrage, allowed_time, cargo_number, cargo_owner, lng_carrier, created_by, company_id,
    $columns = array_diff($columns, ['id', 'ship_nomination_id', 'created_at', 'updated_at', 'sts_start_time', 'sts_end_time', 'tank_condition', 'gross_volume', 'net_energy', 'laytime_formula_id', 'is_demurrage', 'allowed_time', 'cargo_number', 'cargo_owner', 'lng_carrier', 'created_by', 'company_id', 'demurrage_calculated', 'berthing']);

    if ($options) {
      $human_readable = array_map(function ($column) {
        $exploded = explode('_', $column);
        $exploded = array_map(function ($word) {
          return ucfirst($word);
        }, $exploded);
        return implode(' ', $exploded);
      }, $columns);

      return array_combine($columns, $human_readable);
    }

    return $columns;
  }

  public function getInformasiOperasional()
  {
    $berthing = $this->berthing;
    $unloading_time = $this->unloading_time;
    $sts_time = $this->sts_time;

    return [
      'Berthing' => $berthing,
      'Unloading Time' => $unloading_time,
      'STS Time' => $sts_time,
    ];
  }
}
