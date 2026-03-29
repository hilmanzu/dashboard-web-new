<?php

namespace App\Console\Commands\Survey;

use App\Mail\Survey\SurveyReminder;
use App\Models\Survey;
use App\Models\User;
use App\Notifications\Survey\SurveyReminderNotification;
use Illuminate\Console\Command;

class NotifySurveyReminder extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'notify:survey-reminder';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Notify survey reminder to all users assigned to a survey';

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
    // get all surveys
    $surveys = Survey::all();

    // for each survey, notify SurveyReminder event for each user assigned to that survey
    foreach ($surveys as $survey) {
      $surveyCustomers = $survey->surveyCustomer;
      foreach ($surveyCustomers as $surveyCustomer) {
        $user = User::find($surveyCustomer->user_id);
        $user->notify(new SurveyReminderNotification($survey));
      }
    }
  }
}
