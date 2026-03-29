<?php

namespace App\Models;

use App\Enums\LaytimeFormula as LaytimeFormulaEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaytimeFormula extends Model
{
  use HasFactory;

  protected $table = 'laytime_formula';

  protected $fillable = [
    'formula_name',
    'start_column_name_start',
    'start_column_name_end',
    'end_column_name_start',
    'end_column_name_end',
    'formula',
  ];

  protected $appends = [
    'formula_number',
    'variable_a',
    'variable_b',
  ];

  protected $result = [];

  protected static function boot()
  {
    parent::boot();
    static::saving(function ($model) {
      if ($model->start_column_name_start !== null && !$model->isColumnNameValid($model->start_column_name_start)) {
        throw new \Exception("Column name {$model->start_column_name_start} is not valid");
      }

      if ($model->start_column_name_end !== null && !$model->isColumnNameValid($model->start_column_name_end)) {
        throw new \Exception("Column name {$model->start_column_name_end} is not valid");
      }

      if ($model->end_column_name_start !== null && !$model->isColumnNameValid($model->end_column_name_start)) {
        throw new \Exception("Column name {$model->end_column_name_start} is not valid");
      }

      if ($model->end_column_name_end !== null && !$model->isColumnNameValid($model->end_column_name_end)) {
        throw new \Exception("Column name {$model->end_column_name_end} is not valid");
      }
    });
  }

  public function isColumnNameValid($columnName)
  {
    $allowedColumnList = LaytimeDemurrage::getAllowedColumnForLaytimeFormula();

    return in_array($columnName, $allowedColumnList);
  }

  public function laytimeDemurrage()
  {
    return $this->hasMany(LaytimeDemurrage::class, 'laytime_formula_id', 'id');
  }

  public function getFormulaAttribute($value)
  {
    return LaytimeFormulaEnum::from($value)->getName();
  }

  public function getFormulaNumberAttribute()
  {
    return $this->formula ? LaytimeFormulaEnum::fromName($this->formula)->getKey() : null;
  }

  public function getReadableVariable($start_column_name, $end_column_name)
  {

    $column_list = LaytimeDemurrage::getAllowedColumnForLaytimeFormula(true);

    $readable_start_column = $column_list[$start_column_name];
    $readable_end_column = $column_list[$end_column_name];

    return $readable_start_column . ' - ' . $readable_end_column;
  }

  public function getVariableAAttribute()
  {
    if (is_null($this->start_column_name_start) && is_null($this->start_column_name_end))
      return null;

    return $this->getReadableVariable($this->start_column_name_start, $this->start_column_name_end);
  }

  public function getVariableBAttribute()
  {
    if (is_null($this->end_column_name_start) && is_null($this->end_column_name_end))
      return null;

    return $this->getReadableVariable($this->end_column_name_start, $this->end_column_name_end);
  }

  public function getAllowedColumnForLaytimeFormula($options = false): array
  {
    $column_list = LaytimeDemurrage::getAllowedColumnForLaytimeFormula($options);

    return $column_list;
  }

  public function getCalculation(LaytimeDemurrage $laytimeDemurrage = null, $start_column_name_start = null, $start_column_name_end = null, $end_column_name_start = null, $end_column_name_end = null, $formula = "Tidak Ada")
  {
    if (is_null($laytimeDemurrage))
      return null;

    $start_var = $start_column_name_start;
    $end_var = $start_column_name_end;
    $start = new Carbon($laytimeDemurrage->$start_var);
    $end = new Carbon($laytimeDemurrage->$end_var);

    $variable_a = $this->variable_a ?? $this->getReadableVariable($start_column_name_start, $start_column_name_end);

    $this->result[$variable_a]['Actual Time']['HH'] = str_pad($end->diffInHours($start), 2, '0', STR_PAD_LEFT);
    $this->result[$variable_a]['Actual Time']['MM'] = str_pad($end->diffInMinutes($start) % 60, 2, '0', STR_PAD_LEFT);
    $this->result[$variable_a]['Actual Time']['Decimal Hours'] = number_format($end->diffInMinutes($start) / 60, 2, '.', '');

    if (is_null($end_column_name_start) && is_null($end_column_name_end)) {
      $this->result['Laytime Realized']['Actual Time']['HH'] = str_pad($this->result[$variable_a]['Actual Time']['HH'], 2, '0', STR_PAD_LEFT);
      $this->result['Laytime Realized']['Actual Time']['MM'] = str_pad($this->result[$variable_a]['Actual Time']['MM'], 2, '0', STR_PAD_LEFT);
      $this->result['Laytime Realized']['Actual Time']['Decimal Hours'] = $this->result[$variable_a]['Actual Time']['Decimal Hours'];

      if (!is_null($laytimeDemurrage->allowed_time))
        $this->result['Demurrage'] = $this->result['Laytime Realized']['Actual Time']['Decimal Hours'] > $laytimeDemurrage->allowed_time;
    }

    if (is_null($laytimeDemurrage->allowed_time) && is_null($end_column_name_start) && is_null($end_column_name_end))
      return $this->result;

    $start_var = $end_column_name_start;
    $end_var = $end_column_name_end;
    $start = new Carbon($laytimeDemurrage->$start_var);
    $end = new Carbon($laytimeDemurrage->$end_var);

    $variable_b = $this->variable_b ?? $this->getReadableVariable($end_column_name_start, $end_column_name_end);

    $this->result[$variable_b]['Actual Time']['HH'] = str_pad($end->diffInHours($start), 2, '0', STR_PAD_LEFT);
    $this->result[$variable_b]['Actual Time']['MM'] = str_pad($end->diffInMinutes($start) % 60, 2, '0', STR_PAD_LEFT);
    $this->result[$variable_b]['Actual Time']['Decimal Hours'] = number_format($end->diffInMinutes($start) / 60, 2, '.', '');;

    $calculated = LaytimeFormulaEnum::fromName($formula)->calculate(
      $this->result[$variable_a]['Actual Time']['Decimal Hours'],
      $this->result[$variable_b]['Actual Time']['Decimal Hours']
    );

    $calculated_name = ($this->result[$variable_a]['Actual Time']['Decimal Hours'] == $calculated) ? $variable_a : $variable_b;

    $this->result['Laytime Realized'] = [
      'Actual Time' => [
        'HH' => str_pad($this->result[$calculated_name]['Actual Time']['HH'], 2, '0', STR_PAD_LEFT),
        'MM' => str_pad($this->result[$calculated_name]['Actual Time']['MM'], 2, '0', STR_PAD_LEFT),
        'Decimal Hours' => $this->result[$calculated_name]['Actual Time']['Decimal Hours'],
      ],
    ];

    if (is_null($laytimeDemurrage->allowed_time))
      return $this->result;

    $this->result['Demurrage'] = $this->result['Laytime Realized']['Actual Time']['Decimal Hours'] > $laytimeDemurrage->allowed_time;

    return $this->result;
  }

  public function calculate(LaytimeDemurrage $laytimeDemurrage)
  {
    if (is_null($laytimeDemurrage))
      return null;

    if (is_null($laytimeDemurrage->laytime_formula_id)) {
      $this->getCalculation(
        $laytimeDemurrage,
        "all_fast",
        "completed_disconnection_of_hose",
        "all_fast",
        "document_on_board",
        "Tercepat"
      );
    } else {
      $this->getCalculation(
        $laytimeDemurrage,
        $this->start_column_name_start,
        $this->start_column_name_end,
        $this->end_column_name_start,
        $this->end_column_name_end,
        $this->formula
      );
    }

    return $this->result;
  }
}
