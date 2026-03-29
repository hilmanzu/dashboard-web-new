<?php

namespace App\Events;

use App\Models\Survey;
use App\Models\SurveyResponse;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SatisfactoryCustomerSurveySubmitEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public SurveyResponse $survey;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(SurveyResponse $survey)
    {
        $this->survey = $survey;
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
