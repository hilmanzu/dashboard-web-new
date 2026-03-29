<?php

namespace App\Listeners;

use App\Events\ShipNominationPlanningEvent;
use App\Mail\ShipNominationPlanningMail;
use App\Mail\ShipNominationSubmitMail;
use App\Models\ShipNomination;
use App\Models\User;
use App\Notifications\ShipNominationPlanningNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class ShipNominationPlanningListener
{
    public ShipNomination $shipNomination;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(ShipNomination $shipNomination)
    {
        $this->shipNomination = $shipNomination;
    }

    /**
     * Handle the event.
     *
     * @param \App\Events\ShipNominationPlanningEvent $event
     * @return void
     */
    public function handle(ShipNominationPlanningEvent $event)
    {
        $users_operasi = User::whereHas('userInfo', function($q){
          $q->where('division_id', 4);
        })->get();

        $user_kepala_div_operasi = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 2)->where('division_id', 4);
        })->get();

        $user_dept_kelautan = User::whereHas('userInfo', function($q){
          $q->where('department_id', 11);
        })->get();

        $user_kepala_dept_ops = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 3)->where('department_id', 5);
        })->get();

        $dirut = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 1)->whereNull('department_id')->whereNull('division_id');
        })->first();

        Notification::send($users_operasi, new ShipNominationPlanningNotification($event->shipNomination));


        // Mail::to([$user_kepala_div_operasi, $user_dept_kelautan, $user_kepala_dept_ops])->cc(['commercial@pgnlng.co.id', 'komersial@pgnlng.co.id', $dirut])->send(new ShipNominationPlanningMail($event->shipNomination));
        
    }
}
