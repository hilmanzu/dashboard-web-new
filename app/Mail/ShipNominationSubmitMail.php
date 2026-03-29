<?php

namespace App\Mail;

use App\Models\ShipNomination;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ShipNominationSubmitMail extends Mailable
{
    use Queueable, SerializesModels;

    public ShipNomination $shipNomination;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ShipNomination $shipNomination)
    {
        $this->shipNomination = $shipNomination;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $client = $this->shipNomination->client->name;
        return $this->view('email.ship_nomination.submit', [
            'client_name' => $client,
            'module_link' => route('shipNomination.index'),
        ])->subject('Ship Nomination');
    }
}
