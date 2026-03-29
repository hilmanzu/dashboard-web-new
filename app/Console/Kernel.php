<?php

namespace App\Console;

use App\Console\Commands\Survey\NotifySurveyReminder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
  protected $commands = [
    NotifySurveyReminder::class,
  ];

  /**
   * Define the application's command schedule.
   *
   * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
   * @return void
   */
  protected function schedule(Schedule $schedule)
  {
    // now set to thirty minutes for testing, after ok, set to daily
    // $schedule->command('lngsupplyprojection:cron')->everyThirtyMinutes();
    $schedule->command('reminder:administration-contract')->dailyAt('06:00');
    // $schedule->command('lngnomination:progress')->everyMinute();
    // $schedule->command('lngnomination:done')->everyMinute();
    // $schedule->command('reminder:lng-supply-projection-fill-ship-nomination')->everyMinute();
    // $schedule->command('reminder:survey-first-semester')->cron("0 0 15 6 *");
    // $schedule->command('reminder:survey-second-semester')->cron("0 0 15 12 *");
    $schedule->command('notify:survey-reminder')->cron("0 0 15 6 *");
    $schedule->command('notify:survey-reminder')->cron("0 0 15 12 *");
    $schedule->command('notify:dak-expiration')->dailyAt('00:00');
  }

  /**
   * Register the commands for the application.
   *
   * @return void
   */
  protected function commands()
  {
    $this->load(__DIR__ . '/Commands');

    require base_path('routes/console.php');
  }
}
