<?php

namespace App\Mail;

use App\Models\ShipNomination;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ShipNominationPlanningMail extends Mailable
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
        $day = Carbon::createFromFormat('Y-m-d', $this->shipNomination->scheduled_unloading);
        $dayFormatted = date_format($day, 'd F Y');
        $client = $this->shipNomination->client->name;
        $ship = $this->shipNomination->ship->name;

        return $this->view('email.ship_nomination.planning', [
            'client_name' => $client,
            'day' => $dayFormatted,
            'module_link' => route('shipNomination.show', $this->shipNomination->id),
            'ship' => $ship
        ])
            ->subject("Ship Nomination Assignment")
            ->attach(storage_path('app/public/ship-nomination/'.'Ship_Nomination_'.$this->shipNomination->ship->name." ".date('d F Y', strtotime($this->shipNomination->approved_date)).".pdf"));
    }
}
