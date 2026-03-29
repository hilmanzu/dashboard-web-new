<?php

namespace App\Listeners;

use App\Events\LaytimeDemurrageSubmitEvent;
use App\Models\LaytimeDemurrage;
use App\Models\User;
use App\Notifications\LaytimeDemurrageCreatedNotification;
use Illuminate\Support\Facades\Notification;

class LaytimeDemurrageSubmitListener
{
    public LaytimeDemurrage $laytimeDemurrage;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(LaytimeDemurrage $laytimeDemurrage)
    {
        $this->laytimeDemurrage = $laytimeDemurrage;
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\LaytimeDemurrageSubmitEvent  $event
     * @return void
     */
    public function handle(LaytimeDemurrageSubmitEvent $event)
    {
        // $dirut = User::whereHas('userInfo', function($q){
        //   $q->where('duty_id', 1)->whereNull('department_id')->whereNull('division_id');
        // })->get();
        $dir_div_komersial = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 1)->where('division_id', 3);
        })->get();
        $ka_div_ops = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 2)->where('division_id', 4);
        })->get();
        $ka_div_komersial = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 3);
        })->get();
        $ka_dept_ops_laut = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 3)->where('department_id', 11);
        })->get();
        $ka_dept_ops_pelihara = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 3)->where('department_id', 5);
        })->get();
        

        // Notification::send($dirut, new LaytimeDemurrageCreatedNotification($event->laytimeDemurrage));
        Notification::send($dir_div_komersial, new LaytimeDemurrageCreatedNotification($event->laytimeDemurrage));
        Notification::send($ka_div_ops, new LaytimeDemurrageCreatedNotification($event->laytimeDemurrage));
        Notification::send($ka_div_komersial, new LaytimeDemurrageCreatedNotification($event->laytimeDemurrage));
        Notification::send($ka_dept_ops_laut, new LaytimeDemurrageCreatedNotification($event->laytimeDemurrage));
        Notification::send($ka_dept_ops_pelihara, new LaytimeDemurrageCreatedNotification($event->laytimeDemurrage));
    }
}