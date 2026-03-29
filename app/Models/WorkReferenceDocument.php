<?php

namespace App\Models;

use App\Enums\WorkReferenceDocumentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkReferenceDocument extends Model
{
  use HasFactory;
  // use SoftDeletes;

  public $timestamps = true;
  public $incrementing = true;

  protected $table = 'work_reference_documents';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'wrd_name',
    'document_number',
    'division_id',
    'document_type',
    'description',
    'created_by',
  ];

  protected $appends = [
    'document_type_number',
    'start_date',
    'end_date',
    'status_text',
    'status_color',
    'sortable_duration',
  ];

  protected static function booted()
  {
    static::deleting(function (WorkReferenceDocument $wrd) {
      $wrd->revisions()->delete();
    });
  }

  public function user()
  {
    return $this->hasOne(User::class, 'id', 'created_by');
  }

  public function division()
  {
    return $this->belongsTo(Division::class, 'division_id', 'id');
  }

  public function revisions()
  {
    return $this->hasMany(WorkReferenceDocumentRevision::class, 'work_reference_document_id', 'id');
  }

  public function getCurrentDocument()
  {
    return $this->revisions()->latest()->first();
  }

  public function getDocumentTypeAttribute($value)
  {
    return $value ? WorkReferenceDocumentType::from($value)->getName() : null;
  }

  public function getDocumentTypeNumberAttribute()
  {
    return $this->document_type ? WorkReferenceDocumentType::fromName($this->document_type)->getKey() : null;
  }

  public function getStartDateAttribute()
  {
    return $this->getCurrentDocument()->revision_date ?? null;
  }

  public function getEndDateAttribute()
  {
    return $this->getCurrentDocument()->end_date ?? null;
  }

  public function getStatusTextAttribute()
  {
    return $this->getStatusText();
  }

  public function getStatusColorAttribute()
  {
    return $this->getStatusColor();
  }

  public function getSortableDurationAttribute()
  {
    $diff = $this->calculateYearMonthDayLeft();

    $year = isset($diff["Year"]) ? $diff["Year"] : 0;
    $month = isset($diff["Month"]) ? $diff["Month"] : 0;
    $day = isset($diff["Day"]) ? $diff["Day"] : 0;

    return sprintf('%04d-%02d-%02d', $year, $month, $day) ?? null;
  }

  public function calculateEndDateDiff()
  {
    $end_date = date_create($this->getCurrentDocument()->end_date);
    $now = now();
    $diff = $now->diff($end_date);

    return $diff;
  }

  public function isExpired()
  {
    $diff = $this->calculateEndDateDiff();

    return $diff->invert == 1;
  }

  public function calculateYearMonthDayLeft()
  {
    if ($this->getCurrentDocument() == null)
      return null;

    $diff = $this->calculateEndDateDiff();

    $difference = [];

    if ($diff->y > 0)
      $difference["Year"] = $diff->y;

    if ($diff->m > 0)
      $difference["Month"] = $diff->m;

    if ($diff->d > 0)
      $difference["Day"] = $diff->d;

    return $difference;
  }

  public function getStatusText()
  {
    if ($this->getCurrentDocument() == null)
      return null;

    $diff = $this->calculateYearMonthDayLeft();

    $text = '';

    if (isset($diff["Year"])) {
      $text .= $diff["Year"] . ' Tahun';
    }

    if (isset($diff["Month"])) {
      $text .= (isset($diff["Year"])) ? ' ' . $diff["Month"] . ' Bulan' : $diff["Month"] . ' Bulan';
    }

    if (isset($diff["Day"])) {
      $text .= (isset($diff["Year"]) || isset($diff["Month"])) ? ' ' . $diff["Day"] . ' Hari' : $diff["Day"] . ' Hari';
    }

    if ($this->isExpired()) {
      return 'Expired';
    }

    return $text;
  }

  public function getStatusColor()
  {
    if ($this->getCurrentDocument() == null)
      return null;

    if ($this->isExpired()) {
      return 'danger';
    }

    $diff = $this->calculateYearMonthDayLeft();

    if (isset($diff["Day"]) && !isset($diff["Month"]) && !isset($diff["Year"])) {
      return 'warning';
    }

    return 'success';
  }

  public function isTimeToNotify()
  {
    $diff = $this->calculateEndDateDiff();

    if ($diff->y > 0 || $diff->m > 6)
      return false;

    if (($diff->m == 6 && $diff->d == 0) || ($diff->m == 3 && $diff->d == 0))
      return true;

    if ($diff->m <= 3 && $diff->days % 14 == 0)
      return true;

    return false;
  }
}
