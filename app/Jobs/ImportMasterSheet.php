<?php

namespace App\Jobs;

use App\Models\LNGProperties;
use App\Models\MasterSheet;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Imtigger\LaravelJobStatus\Trackable;

class ImportMasterSheet implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Trackable;

  const NOTHING = 204;
  const STARTED = 200;
  const IMPORTED = 201;
  const BAD_REQUEST = 400;
  const OUTDATED = 205;

  private $filePath;

  /**
   * Create a new job instance.
   *
   * @return void
   */
  public function __construct($filePath)
  {
    $this->prepareStatus();
    $this->filePath = $filePath;
  }

  public function getFilePath()
  {
    return $this->filePath;
  }

  /**
   * Execute the job.
   *
   * @return void
   */
  public function handle()
  {
    $status = [
      'code' => self::STARTED,
      'status' => 'pending',
    ];

    $this->setOutput($status);

    $filePath = $this->getFilePath();

    DB::beginTransaction();
    try {
      MasterSheet::import($filePath);
      LNGProperties::import($filePath);

      DB::commit();

      $status['code'] = self::IMPORTED;
      $status['status'] = 'success';
      $status['message'] = 'Data berhasil diimport.';
      $this->setOutput($status);
    } catch (\Exception $e) {
      DB::rollBack();

      $status['code'] = self::BAD_REQUEST;
      $status['status'] = 'error';
      $status['error'] = 'Terjadi kesalahan saat mengimport data. ' . $e->getMessage();
      $this->setOutput($status);
    }

    Storage::delete($filePath);
  }
}
