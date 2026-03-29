<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Mail\KeluhanSubmited;
use App\Models\Keluhan;
use App\Models\User;


class KeluhanPelangganSubmitNotification extends Notification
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
        return (new KeluhanSubmited(
          $this->keluhan->nama_perusahaan,
          route('keluhan.detail', ['id' => $this->keluhan->id]),
          $notifiable->name,
        ))->to($notifiable->email);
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
            'message' => "Telah menerima 1 Keluhan Pelanggan dari Perusahaan $company"
        ];
    }
}
