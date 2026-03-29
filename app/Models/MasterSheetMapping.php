<?php

namespace App\Models;

use App\Enums\MasterSheetMapping as EnumsMasterSheetMapping;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSheetMapping extends Model
{
  use HasFactory;

  protected $table = 'master_sheet_mapping';

  protected $fillable = [
    'excel_column',
    'database_table',
    'database_column',
  ];

  protected $appends = [
    'value',
    'drive_id',
    'file_id',
  ];

  public function getValueAttribute($value)
  {
    return $value ? EnumsMasterSheetMapping::from($value)->getName() : null;
  }

  public function getDriveIdAttribute()
  {
    return ($this->id == EnumsMasterSheetMapping::ONEDRIVE) ? $this->excel_column : null;
  }

  public function getFileIdAttribute()
  {
    return ($this->id == EnumsMasterSheetMapping::ONEDRIVE) ? $this->database_table : null;
  }

  public function masterSheet()
  {
    return $this->belongsTo(MasterSheet::class);
  }

  public static function updateSetting(array $settings)
  {
    // $settings = [ 0 => "A" ] where 0 is Date
    $newValues = [];

    foreach ($settings as $key => $value) {
      $newValues[] = [
        'id' => $key,
        'excel_column' => $value,
        'database_table' => EnumsMasterSheetMapping::getTableName($key),
        'database_column' => EnumsMasterSheetMapping::getColumnName($key),
      ];
    }

    MasterSheetMapping::upsert($newValues, ['id'], ['excel_column', 'database_table', 'database_column']);
  }
}
