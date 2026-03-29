<?php

namespace App\Listeners;

use App\Events\ShipNominationSubmitEvent;
use App\Mail\ShipNominationPlanningMail;
use App\Mail\ShipNominationSubmitMail;
use App\Models\ShipNomination;
use App\Models\User;
use App\Notifications\ShipNominationSubmitNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class ShipNominationSubmitListener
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
     * @param \App\Events\ShipNominationSubmitEvent $event
     * @return void
     */
    public function handle(ShipNominationSubmitEvent $event)
    {
        $users = User::whereHas('userInfo', function($q){
          $q->where('division_id', 3); //divisi komersial
        })->get();
        
        Notification::send($users, new ShipNominationSubmitNotification($event->shipNomination));
        Mail::to('commercial@pgnlng.co.id')->cc('komersial@pgnlng.co.id')->send(new ShipNominationSubmitMail($event->shipNomination));
    }
}
