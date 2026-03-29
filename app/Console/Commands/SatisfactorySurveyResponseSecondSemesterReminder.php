<?php

namespace App\Console\Commands;

use App\Models\Survey;
use App\Notifications\SatisfactoryCustomerSurveyReminderNotification;
use App\Notifications\SatisfactoryCustomerSurveyReminderSecondNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SatisfactorySurveyResponseSecondSemesterReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:second-semester-survey-response';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder email to external user that need to submit the survey response in end of Second Semester';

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
        $surveys = Survey::with('surveyCustomer.user')->get();
        foreach ($surveys as $survey) {
            foreach ($survey->surveyCustomer as $customer) {
                Notification::send($customer->user, new SatisfactoryCustomerSurveyReminderSecondNotification($survey));
            }
        }
        $this->info('The command was successful!');
    }
}
