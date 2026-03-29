<?php

namespace App\Listeners;

use App\Events\LngNominationCreated;
use App\Mail\LNGNominationNominatedMail;
use App\Mail\LngNominationSubmitMail;
use App\Models\LNGNomination;
use App\Models\User;
use App\Notifications\LNGNominationNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class LngNominationSubmitNotify
{
    public LNGNomination $LNGNomination;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(LNGNomination $LNGNomination)
    {
        $this->LNGNomination = $LNGNomination;
    }

    /**
     * Handle the event.
     *
     * @param \App\Events\LngNominationCreated $event
     * @return void
     */
    public function handle(LngNominationCreated $event)
    {
        // $users = User::role('internal')->permission('lngNomination.index')->get();
        // for test purpose, please remove this line after test
        // $users = User::all();
        $users_operasi = User::whereHas('userInfo', function($q){
          $q->where('department_id', 5);
        })->get();

        $user_kepala_div_komersial = User::whereHas('userInfo', function($q){
          $q->where('duty_id', 2)->where('division_id', 3);
        })->get();
        



        Notification::send($users_operasi, new LNGNominationNotification($event->LNGNomination));
        Notification::send($user_kepala_div_komersial, new LNGNominationNotification($event->LNGNomination));

        Mail::to('commercial@pgnlng.co.id')->send( new LngNominationSubmitMail($event->LNGNomination));
        // Mail::to('gascontrol@pgnlng.co.id')->cc(['commercial@pgnlng.co.id', 'komersial@pgnlng.co.id', 'dop@pgnlng.co.id'])->send( new LngNominationSubmitMail($event->LNGNomination));
    }
}
