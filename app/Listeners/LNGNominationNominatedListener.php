<?php

namespace App\Listeners;

use App\Events\LNGNominationNominatedEvent;
use App\Mail\LNGNominationNominatedMail;
use App\Mail\LngNominationSubmitMail;
use App\Models\LNGNomination;
use App\Models\User;
use App\Notifications\LNGNominationNominatedNotification;
use App\Notifications\LNGNominationNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class LNGNominationNominatedListener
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
     * @param \App\Events\LNGNominationNominatedEvent $event
     * @return void
     */
    public function handle(LNGNominationNominatedEvent $event)
    {
        //$users = User::role('admin')->permission('lngNomination.index')->get();
        // for test purpose, please remove this line after test
        // $users = User::all();
        $users_operasi = User::whereHas('userInfo', function($q){
          $q->where('division_id', 4);
        })->get();

        $user_CC = [
          'dop@pgnlng.co.id',
          'komersial@pgnlng.co.id',
          'dko@pgnlng.co.id ',
          'ccr.pgnl@hoeghlng.no',
          'PGN.GasPlanning.Reg1@pertamina.com',
          'PGN.gmc.sbu3@pertamina.com',
          'operation@hoeghlng.com',
          'hlfm.marine@hoeghlng.com',
          'cheng.pgnl@hoeghlng.no',
          'choff.pgnl@hoeghlng.no',
          'ecr.pgnl@hoeghlng.no',
          'markus.hendra@hoeghlng.com',
          'irman.rumadja@hoeghlng.com',
          'asbjorn.hoddevik@hoeghlng.com'
        ];

        // Notification::send($users_operasi, new LNGNominationNominatedNotification($event->LNGNomination));
        
        if ($event->LNGNomination->status == LNGNomination::LNG_NOMINATION_STATUS_NOMINATED 
        || $event->LNGNomination->status == LNGNomination::LNG_NOMINATION_STATUS_REVISION) {
            Mail::to('aldiansyahmuhammadrizki@gmail.com')->send(new LNGNominationNominatedMail($event->LNGNomination));
            // Mail::to('rizkytahir96@gmail.com')->send(new LNGNominationNominatedMail($event->LNGNomination));
            Mail::to('commercial@pgnlng.co.id')->send(new LNGNominationNominatedMail($event->LNGNomination));
            // Mail::to(master.pgnl@hoeghlng.no)->send(new LNGNominationNominatedMail($event->LNGNomination))->cc($user_CC);
        }
        if ($event->LNGNomination->status == LNGNomination::LNG_NOMINATION_STATUS_INFO) {
            Mail::to('commercial@pgnlng.co.id')->send(new LngNominationSubmitMail($event->LNGNomination));
            // Mail::to(master.pgnl@hoeghlng.no)->send(new LngNominationSubmitMail($event->LNGNomination))->cc($user_CC);
        }
    }
}
