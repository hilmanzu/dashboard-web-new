<?php

namespace App\Console\Commands\WRD;

use App\Models\UserInfo;
use App\Models\WorkReferenceDocument;
use App\Notifications\WRD\ReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class NotifyExpiration extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'notify:dak-expiration';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Membuat reminder untuk DAK yang akan segera habis masa berlakunya';

  /**
   * Create a new command instance.
   *
   * @return void
   */
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * Execute the console command.
   *
   * @return int
   */
  public function handle()
  {
    $WorkReferenceDocuments = WorkReferenceDocument::all();

    foreach ($WorkReferenceDocuments as $WorkReferenceDocument) {
      if ($WorkReferenceDocument->getCurrentDocument() == null)
        continue;

      $latestWRD = $WorkReferenceDocument->getCurrentDocument();

      if ($latestWRD->end_date == null)
        continue;

      if (!$WorkReferenceDocument->isTimeToNotify())
        continue;

      $divisionId = $latestWRD->workReferenceDocument->division_id;

      $userInfos = UserInfo::where('division_id', $divisionId)->get();

      foreach ($userInfos as $userInfo) {
        $user = $userInfo->user;
        $user->notify(new ReminderNotification($WorkReferenceDocument));
      }
    }
    return 0;
  }
}
