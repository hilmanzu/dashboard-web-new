<?php

namespace App\Notifications;

use App\Mail\ShipNominationSubmitMail;
use App\Models\ShipNomination;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;


class ShipNominationSubmitNotification extends Notification
{
    use Queueable;

    public ShipNomination $shipNomination;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(ShipNomination $shipNomination)
    {
        $this->shipNomination = $shipNomination;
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

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        // $notifiable will return user object
        return (new ShipNominationSubmitMail($this->shipNomination))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $user = User::find($this->shipNomination->created_by);
        $name = '';
        if($user->userInfo->type == 1){
          $name = $user->name." (".$user->userInfo->division->name.")";
          $company = $user->userInfo->division->name;
        }else if($user->userInfo->type == 2){
          $name = $user->name." (".$user->company->name.")";
          $company = $user->company->name;
        }else{
          $name = $user->name;
          $company = $user->name;
        }

        $eta = date('d F Y', strtotime($this->shipNomination->scheduled_loading));
        $ship = $this->shipNomination->ship->name;

        return [
            'id' => $this->shipNomination->id,
            'module' => 'Perencanaan Ship Nomination',
            'by' => $name,
            'link' => route('shipNomination.show', ["id" => $this->shipNomination->id]),
            'message' => "Berikut disampaikan Ship Nomination untuk rencana Kargo <b>$company</b> pada ETA <b>$eta</b> dengan menggunakan <b>$ship</b>."
        ];
    }
}
