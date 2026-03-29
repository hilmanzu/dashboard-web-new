<?php

namespace App\Events;

use App\Models\LNGSupplyProjection;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LNGSupplyProjectionSubmitEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels, Queueable;

    public LNGSupplyProjection $LNGSupplyProjection;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(LNGSupplyProjection $LNGSupplyProjection)
    {
        $this->LNGSupplyProjection = $LNGSupplyProjection;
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
