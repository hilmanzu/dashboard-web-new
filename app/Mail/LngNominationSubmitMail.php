<?php

namespace App\Mail;

use App\Models\LNGNomination;
use DateTime;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LngNominationSubmitMail extends Mailable
{
    use Queueable, SerializesModels;

    public LNGNomination $LNGNomination;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(LNGNomination $LNGNomination)
    {
        $this->LNGNomination = $LNGNomination;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $day = date('d F Y', strtotime($this->LNGNomination->days[0]->operation_date));
        $payload = [
            'day' => $day,
            'module_link' => route('lngNomination.show', $this->LNGNomination->id),
            'user_full_name' => 'Oktavian Nanda S'
        ];

        if ($this->LNGNomination->total_revision > 0 && !is_null($this->LNGNomination->total_revision)) {
            $revisionNumber = "0" . $this->LNGNomination->total_revision;
            if ($this->LNGNomination->total_revision > 9) {
                $revisionNumber = $this->LNGNomination->total_revision;
            }

            $payload['revision'] = "Rev " . $revisionNumber;
        }
        return $this->
        view('email.lng_nomination.submit', $payload)
            ->subject('LNG Nomination');
    }
}
