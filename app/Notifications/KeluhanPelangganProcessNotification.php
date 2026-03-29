<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;



use App\Mail\KeluhanAccepted;
use App\Models\Keluhan;

class KeluhanPelangganProcessNotification extends Notification
{
    use Queueable;
    public Keluhan $keluhan;
    private $divisi_terkait;
    private $user_divisi_terkait;
    private $jangka_waktu;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Keluhan $keluhan)
    {
        $this->keluhan = $keluhan;
        $this->divisi_terkait = User::find($keluhan->divisi_terkait_user_id);
        $this->user_divisi_terkait = $this->divisi_terkait->name;
        $this->user_divisi_terkait .= $this->divisi_terkait->userInfo->department ? " dari departemen ".$this->divisi_terkait->userInfo->department->name : "";
        $this->user_divisi_terkait .= $this->divisi_terkait->userInfo->division ? " divisi ".$this->divisi_terkait->userInfo->division->name : "";
        $this->jangka_waktu = date_diff(date_create($this->keluhan->penyelesaian), date_create($this->keluhan->created_at))->format('%a');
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
      return (new KeluhanAccepted(
          $this->keluhan->nama_perusahaan,
          route('keluhan.detail',
          ['id' => $this->keluhan->id]),
          $this->jangka_waktu,
          $this->user_divisi_terkait,
          $notifiable->name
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
            'message' => "Terdapat 1 Keluhan Pelanggan dari Perusahaan $company untuk dapat ditindaklanjuti oleh $this->user_divisi_terkait dalam $this->jangka_waktu Hari lagi."
        ];
    }
}
