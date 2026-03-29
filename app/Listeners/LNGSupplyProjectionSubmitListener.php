<?php

namespace App\Listeners;

use App\Events\LNGSupplyProjectionSubmitEvent;
use App\Mail\LNGSupplyProjectionCreatedMail;
use App\Models\LNGSupplyProjection;
use App\Models\User;
use App\Notifications\LNGSupplyProjectionCreatedNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class LNGSupplyProjectionSubmitListener
{
    public LNGSupplyProjection $LNGSupplyProjection;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(LNGSupplyProjection $LNGSupplyProjection)
    {
        $this->LNGSupplyProjection = $LNGSupplyProjection;
    }

    /**
     * Handle the event.
     *
     * @param \App\Events\LNGSupplyProjectionSubmitEvent $event
     * @return void
     */
    public function handle(LNGSupplyProjectionSubmitEvent $event)
    {
        $users_komersial = User::whereHas('userInfo', function($q){
          $q->where('division_id', 3); //divisi komersial
        })->get();

        $users_other_div_with_supply = User::role('internal')->permission('lngSupplyProjection.index')->get();

        Notification::send($users_other_div_with_supply, new LNGSupplyProjectionCreatedNotification($event->LNGSupplyProjection));
        Notification::send($users_komersial , new LNGSupplyProjectionCreatedNotification($event->LNGSupplyProjection));
        Mail::to($users_komersial)->send(new LNGSupplyProjectionCreatedMail($event->LNGSupplyProjection));
        Mail::to('commercial@pgnlng.co.id')->cc('komersial@pgnlng.co.id')->send(new LNGSupplyProjectionCreatedMail($event->LNGSupplyProjection));
    }
}
