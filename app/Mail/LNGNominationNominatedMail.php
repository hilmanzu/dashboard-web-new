<?php

namespace App\Mail;

use App\Http\Helper\LNGNominationReport;
use App\Models\LNGNomination;
use DateTime;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LNGNominationNominatedMail extends Mailable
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
        $nomination = LNGNomination::with(['days.details', 'user'])->findOrFail($this->LNGNomination->id);
        $pathFile = LNGNominationReport::attachSelectedReport($nomination, "internal");
        $day = date('d F Y', strtotime($this->LNGNomination->days[0]->operation_date));
        $payload = [
            'day' => $day,
            'module_link' => route('lngNomination.show', 1),
            'user_full_name' => 'Yudi S'
        ];

        if ($this->LNGNomination->total_revision > 0 && !is_null($this->LNGNomination->total_revision)) {
            $revisionNumber = "0" . $this->LNGNomination->total_revision;
            if ($this->LNGNomination->total_revision > 9) {
                $revisionNumber = $this->LNGNomination->total_revision;
            }
            $payload['revision'] = "Rev " . $revisionNumber;
        }
        return $this->
        view('email.lng_nomination.nominated', $payload)
            ->subject('LNG Nomination')
            ->attach($pathFile);
    }
}
