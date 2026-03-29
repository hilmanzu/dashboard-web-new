<?php

namespace App\Notifications;

use App\Mail\LaytimeDemurrageSubmitMail;
use App\Models\LaytimeDemurrage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class LaytimeDemurrageCreatedNotification extends Notification
{
    use Queueable;

    public LaytimeDemurrage $laytimeDemurrage;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(LaytimeDemurrage $laytimeDemurrage)
    {
        $this->laytimeDemurrage = $laytimeDemurrage;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new LaytimeDemurrageSubmitMail($this->laytimeDemurrage))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {

        $name = '';
        $user = User::find($this->laytimeDemurrage->created_by);
        $companyName = $user->company->name;
        if($user->userInfo->type == 1){
          $name = User::find($this->laytimeDemurrage->created_by)->name." (Divisi ".$user->userInfo->division->name.")";
        }elseif($user->userInfo->type == 2){
          $name = User::find($this->laytimeDemurrage->created_by)->name." (".$user->company->name.")";
        }else{
          $name = User::find($this->laytimeDemurrage->created_by)->name;
        }

        $text = "Berikut diinformasikan bahwa untuk kegiatan STS $companyName ";
        if ($this->laytimeDemurrage->is_demurrage == 1){
          $text .= "melebihi waktu allowed laytime yang telah disepakati (Demurrage)";
        }
        else{
          $text .= "tidak melebihi waktu allowed laytime yang telah disepakati (Tidak Demurrage)";
        }

        return [
            'id' => $this->laytimeDemurrage->id,
            'module' => 'Laytime dan Demurrage',
            'by' => $name,
            'link' => route('laytimeDemurrage.show', $this->laytimeDemurrage->id),
            'message' => $text
        ];
    }
}
