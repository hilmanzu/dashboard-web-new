<?php

namespace App\Console\Commands;

use App\Models\Administration;
use App\Notifications\AdministrationContractNotification;
use DateTime;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class AdministrationContract extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:administration-contract';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder email to related to administration contract';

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
        $month3FromNow = new DateTime();
        $month1FromNow = new DateTime();
        $month6FromNow = new DateTime();
        date_add($month6FromNow, date_interval_create_from_date_string('6 months'));
        date_add($month3FromNow, date_interval_create_from_date_string('3 months'));
        date_add($month1FromNow, date_interval_create_from_date_string('1 month'));

        error_log($month1FromNow->format('Y-m-d'));

        $administrations6Month = Administration::with(['users', 'documents'])
            ->whereDate('end_date', '=', $month6FromNow)->get();
        $administrations3Month = Administration::with(['users', 'documents'])
            ->whereDate('end_date', '=', $month3FromNow)->get();
        $administrations1Month = Administration::with(['users', 'documents'])
            ->whereDate('end_date', '=', $month1FromNow)->get();

        foreach ($administrations6Month as $datum) {
            Notification::send($datum->users, new AdministrationContractNotification($datum, 6));
        }

        foreach ($administrations3Month as $datum) {
            Notification::send($datum->users, new AdministrationContractNotification($datum, 3));
        }

        foreach ($administrations1Month as $datum) {
            Notification::send($datum->users, new AdministrationContractNotification($datum, 1));
        }

        // $administrations = Administration::with(['users', 'documents'])
        //     ->whereMonth('end_date', '02')->get();

        // foreach($administrations as $datum) {
        //     Notification::send($datum->users, new AdministrationContractNotification($datum));
        // }

        $this->info('The command was successful!');
    }
}
