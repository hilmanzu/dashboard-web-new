<?php

namespace App\Notifications;

use App\Mail\ShipNominationPlanningMail;
use App\Models\ShipNomination;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ShipNominationPlanningNotification extends Notification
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
        return ['database'];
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
        return (new ShipNominationPlanningMail($this->shipNomination))->to($notifiable->email);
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
          if(!is_null($user->userInfo->division)){
            $name = $user->name." (".$user->userInfo->division->name.")";
            $company = $user->userInfo->division->name;
          }else{
            $name = $user->name;
            $company = "";
          }
        }else if($user->userInfo->type == 2){
          $name = $user->name." (".$user->company->name.")";
          $company = $user->company->name;
        }else{
          $name = $user->name;
          $company = $user->name;
        }

        return [
            'id' => $this->shipNomination->id,
            'module' => 'Perencanaan Ship Nomination',
            'by' => $name,
            'link' => route('shipNomination.show', ["id" => $this->shipNomination->id]),
            'message' => "Telah menerima 1 Form Ship Nomination dari <b>$company</b>."
        ];
    }
}
