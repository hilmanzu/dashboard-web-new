<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkReferenceDocumentRevision extends Model
{
  use HasFactory;
  // use SoftDeletes;

  public $timestamps = true;
  public $incrementing = true;

  protected $table = 'work_reference_document_revisions';

  private $path = 'public/dak/revisions';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'work_reference_document_id',
    'url',
    'revision_date',
    'end_date',
  ];

  protected $appends = [
    'file_name',
  ];

  protected static function booted()
  {
    static::deleting(function (WorkReferenceDocumentRevision $wrdr) {
      $wrdr->deleteFile();
    });
  }

  public function workReferenceDocument()
  {
    return $this->belongsTo(WorkReferenceDocument::class, 'work_reference_document_id', 'id');
  }

  public function getUrlAttribute($value)
  {
    return $value ? asset('storage/' . $value) : null;
  }

  public function deleteFile()
  {
    $path = storage_path('storage/app/public' . $this->url);
    if (file_exists($path)) {
      unlink($path);
    }
  }

  public function uploadFile($file)
  {
    $file_name = 'dokumen_acuan_kerja_' . $this->workReferenceDocument->id . '_' . time() . '.' . $file->getClientOriginalExtension();
    $file->storeAs($this->path, $file_name);
    $this->url = str_replace('public/', '', $this->path . '/' . $file_name);
    $this->save();
  }

  public function getFileNameAttribute()
  {
    return basename($this->url);
  }
}
