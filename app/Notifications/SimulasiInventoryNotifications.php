<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Simulation;
use App\Models\User;

class SimulasiInventoryNotifications extends Notification
{
    use Queueable;
    public Simulation $simulation;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Simulation $simulation)
    {
        $this->simulation = $simulation;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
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
        if(User::find($this->simulation->created_by)->userInfo->type == 1){
          $name = User::find($this->simulation->created_by)->name." (".User::find($this->simulation->created_by)->userInfo->division->name.")";
        }else if(User::find($this->simulation->created_by)->userInfo->type == 2){
          $name = User::find($this->simulation->created_by)->name." (".User::find($this->simulation->created_by)->company->name.")";
        }else{
          $name = User::find($this->simulation->created_by)->name;
        }

        return [
            'id' => $this->simulation->id,
            'module' => 'Simulasi Inventori',
            'by' => $name,
            'link' => route('simulation.show', ["simulationId" => $this->simulation->id]),
            'message' => "Telah ditambahkan simulasi inventory baru oleh <b>$name</b>."
        ];
    }
}
