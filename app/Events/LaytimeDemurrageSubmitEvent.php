<?php

namespace App\Events;

use App\Models\LaytimeDemurrage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LaytimeDemurrageSubmitEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public LaytimeDemurrage $laytimeDemurrage;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(LaytimeDemurrage $laytimeDemurrage)
    {
        $this->laytimeDemurrage = $laytimeDemurrage;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
