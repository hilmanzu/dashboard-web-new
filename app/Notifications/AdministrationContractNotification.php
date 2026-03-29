<?php

namespace App\Notifications;

use App\Mail\AdministrationContractRemaining;
use App\Models\Administration;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\User;

class AdministrationContractNotification extends Notification
{
    use Queueable;

    public Administration $administration;
    public $monthsFromNow;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Administration $administration, $monthsFromNow)
    {
        $this->administration = $administration;
        $this->monthsFromNow = $monthsFromNow;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $total_document = count($this->administration->documents);
        $document_names = '';

        foreach ($this->administration->documents as $datum) {
            $document_names .= substr($datum->url, 43);
        }
        $payload = [
            'remaining_time' => date('F jS, Y', strtotime($this->administration->end_date)),
            'doc_name' => $document_names,
            'module_link' => $this->params['module_link'] ?? '-',
            'total_document' => $total_document,
            'monthsFromNow' => $this->monthsFromNow,
        ];
        return (new AdministrationContractRemaining($payload))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $user = User::find($this->administration->created_by);
        $name = '';
        if($user->userInfo->type == 1){
          $name = $user->name." (".$user->userInfo->division->name.")";
        }else if($user->userInfo->type == 2){
          $name = $user->name." (".$user->company->name.")";
        }else{
          $name = $user->name;
        }

        $contract_name = $this->administration->contract_name;
        $contract_end = date('d F Y', strtotime($this->administration->end_date));

        return [
            'id' => $this->administration->id,
            'module' => 'Administrasi Kontrak',
            'by' => $name,
            'link' => route('administration.show', ["id" => $this->administration->id]),
            'message' => "Terdapat 1 dokumen dengan Judul Dokumen $contract_name yang akan berakhir pada $contract_end"
        ];
    }
}