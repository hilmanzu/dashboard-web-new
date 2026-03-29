<?php

namespace App\Notifications;

use App\Mail\LNGSupplyProjectionCreatedMail;
use App\Models\LNGSupplyProjection;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class LNGSupplyProjectionCreatedNotification extends Notification
{
    use Queueable;

    public LNGSupplyProjection $LNGSupplyProjection;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(LNGSupplyProjection $LNGSupplyProjection)
    {
        $this->LNGSupplyProjection = $LNGSupplyProjection;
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
        return (new LNGSupplyProjectionCreatedMail($this->LNGSupplyProjection))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $name = '';
        $user = User::find($this->LNGSupplyProjection->created_by);
        $companyName = $user->company->name;
        if($user->userInfo->type == 1){
          $name = User::find($this->LNGSupplyProjection->created_by)->name." (Divisi ".$user->userInfo->division->name.")";
        }elseif($user->userInfo->type == 2){
          $name = User::find($this->LNGSupplyProjection->created_by)->name." (".$user->company->name.")";
        }else{
          $name = User::find($this->LNGSupplyProjection->created_by)->name;
        }
        return [
            'id' => $this->LNGSupplyProjection->id,
            'module' => 'Permintaan Proyeksi Supply LNG',
            'by' => $name,
            'link' => route('lngSupplyProjection.show', $this->LNGSupplyProjection->id),
            'message' => "Telah menerima 1 Proyeksi Pasokan dan Kebutuhan LNG dari PT $companyName",
        ];
    }
}
