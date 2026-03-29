<?php

namespace App\Listeners;

use App\Events\ChangeStatusEvent;
use App\Models\User;
use App\Notifications\StatusNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class ChangeStatusListener
{
    public $payload;

    /**
     * Create the event listener.
     *
     * @return void
     */

    public function __construct($payload)
    {
        $this->payload = $payload;
    }

    /**
     * Handle the event.
     *
     * @param \App\Events\ChangeStatusEvent $event
     * @return void
     */
    public function handle(ChangeStatusEvent $event)
    {
        $routeModuleName = $this->payload['routeModuleName'];
        //$users = User::permission($routeModuleName)->get();
        $users = User::all();
        Notification::send($users, new StatusNotification($this->payload));
    }
}
