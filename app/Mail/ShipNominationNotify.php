<?php

namespace App\Mail;

use App\Models\ShipNomination;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ShipNominationNotify extends Mailable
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


        $terminal = $this->shipNomination->LNGSupplyProjection->terminal;
        $day = $this->shipNomination->LNGSupplyProjection->est_departure;
        $dayFormatted = date_format($day, 'd F Y');
        $client = $this->shipNomination->client->name;

        return $this->view('email.ship_nomination.notify', [
            'terminal' => $terminal,
            'client_name' => $client,
            'day' => $dayFormatted
        ])
            ->subject('Ship Nomination');
    }
}
