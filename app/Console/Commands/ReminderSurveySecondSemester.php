<?php

namespace App\Console\Commands;

use App\Mail\CustomerSatisfactoryFirstSemesterReminder;
use App\Mail\CustomerSatisfactorySecondSemesterReminder;
use App\Models\SurveyCustomer;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ReminderSurveySecondSemester extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:survey-second-semester';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reminder to fill the survey 2nd semester to its eligble external user via email';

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
        $year = date('Y');
        $month = date('m');
        if ($month < 7) {
            $year = (int)$year - 1;
            $semester = 2;
        } else {
            $semester = 1;
        }

        $surveyCustomer = SurveyCustomer::get();
        foreach($surveyCustomer as $customer) {
            try {
                $userInfo = $customer->user->userInfo;
                $teamName = json_decode($userInfo->external_attributes)->department;
                $payload = [
                    'team_name' => $teamName,
                    'module_link' => route('survey.index'),
                    'module' => $customer->survey->name,
                    'send_to' => $customer->user->email,
                    'year' => $year
                ];
                Mail::to($customer->user->email)->send(new CustomerSatisfactorySecondSemesterReminder($payload));
            } catch (Exception $ex) {
                continue;
            }
        }
    }
}
