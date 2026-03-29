<?php

namespace App\Notifications;

use App\Models\LNGNomination;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Mail\LNGNominationNominatedMail;

class LNGNominationNominatedNotification extends Notification
{
    use Queueable;

    public LNGNomination $LNGNomination;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(LNGNomination $LNGNomination)
    {
        $this->LNGNomination = $LNGNomination;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
      return (new LNGNominationNominatedMail($this->LNGNomination))->to($notifiable->email);
    }



    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $name = $this->LNGNomination->user->first_name;
        $rev = "";
        $day = date('d F Y', strtotime($this->LNGNomination->days[0]->operation_date));

        if ($this->LNGNomination->total_revision > 0 && !is_null($this->LNGNomination->total_revision)) {
            $revisionNumber = "0" . $this->LNGNomination->total_revision;
            if ($this->LNGNomination->total_revision > 9) {
                $revisionNumber = $this->LNGNomination->total_revision;
            }
            $rev = "Rev " . $revisionNumber;
        }

        return [
            'id' => $this->LNGNomination->id,
            'module' => 'Nominasi LNG',
            'by' => $name,
            'link' => route('lngNomination.show', $this->LNGNomination->id),
            'message' => "Here we inform you PLI Daily Nomination Form for $day $rev",
        ];
    }
}
