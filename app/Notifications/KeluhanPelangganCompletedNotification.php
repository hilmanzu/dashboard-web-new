<?php

namespace App\Notifications;

use App\Models\Keluhan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Mail\KeluhanDone;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class KeluhanPelangganCompletedNotification extends Notification
{
    use Queueable;
    public Keluhan $keluhan;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Keluhan $keluhan)
    {
        $this->keluhan = $keluhan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new KeluhanDone(
          $this->keluhan->nama_perusahaan,
          route('keluhan.detail',
          ['id' => $this->keluhan->id]),
          $notifiable->name
        ))
        ->to($notifiable->email)
        ->cc([
          'komersial@pgnlng.co.id',
          'commercial@pgnlng.co.id'
        ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {   
        $user = User::find($this->keluhan->pelapor_id);
        $name = '';
        $company = $this->keluhan->nama_perusahaan;
        if($user->userInfo->type == 1){
          $name = $user->name." (".$user->userInfo->division->name.")";
        }else if($user->userInfo->type == 2){
          $name = $user->name." (".$user->company->name.")";
        }else{
          $name = $user->name;
        }

        return [
          'id' => $this->keluhan->id,
          'module' => 'Keluhan Pelanggan',
          'by' => $name,
          'link' => route('keluhan.detail', ["id" => $this->keluhan->id]),
          'message' => "1 Keluhan Pelanggan dari Perusahaan $company telah ditindaklanjuti oleh PT PGN LNG Indonesia."
        ];
    }
}
