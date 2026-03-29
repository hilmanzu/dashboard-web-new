<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ShipNominationReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $payload;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($payload)
    {
        $this->payload = $payload;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.ship_nomination.reminder', [
            'companyName' => $this->payload['companyName'],
            'terminal' => $this->payload['terminal'],
            'cargoOwner' => $this->payload['cargoOwner'],
            'etd' => $this->payload['etd'],
            'moduleLink' => route('shipNomination.create')
        ])
            ->subject('Ship Nomination Assignment');
    }
}
