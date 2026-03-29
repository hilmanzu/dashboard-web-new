<?php

namespace App\Providers;

use App\Events\FinishedImportingMasterSheet as EventsFinishedImportingMasterSheet;
use App\Events\LngNominationCreated;
use App\Events\StartImportingMasterSheet as EventsStartImportingMasterSheet;
use App\Listeners\FinishedImportingMasterSheet;
use App\Listeners\StartImportingMasterSheet;
use App\Notifications\LNGNominationNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
  /**
   * The event listener mappings for the application.
   *
   * @var array<class-string, array<int, class-string>>
   */
  protected $listen = [
    Registered::class => [
      SendEmailVerificationNotification::class,
    ],
    'Illuminate\Log\Events\MessageLogged' => [
      'App\Listeners\MessageLoggedListener',
    ],
  ];

  /**
   * Register any events for your application.
   *
   * @return void
   */
  public function boot()
  {
    //
  }

  public function shouldDiscoverEvents()
  {
    return true;
  }
}
