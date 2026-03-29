<?php

namespace App\Notifications\WRD;

use App\Mail\WRD\WRDReminder;
use App\Models\WorkReferenceDocument;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class ReminderNotification extends Notification
{
  use Queueable;

  private WorkReferenceDocument $workReferenceDocument;

  /**
   * Create a new notification instance.
   *
   * @return void
   */
  public function __construct(WorkReferenceDocument $workReferenceDocument)
  {
    $this->workReferenceDocument = $workReferenceDocument;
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
    $latestWRD = $this->workReferenceDocument->getCurrentDocument();
    $expirationDate = $latestWRD->end_date;
    $expirationDate = Carbon::parse($latestWRD->end_date);

    return (new WRDReminder(
      [
        "recipient_name" => $notifiable->name,
        "module_link" => route('workReference.revise', ['id' => $this->workReferenceDocument->id]),
        "wrd_name" => $this->workReferenceDocument->wrd_name,
        "end_date" => $expirationDate,
        "diff_in_days" => $expirationDate->diff(Carbon::now())->days
      ]
    ))
      ->to($notifiable->email)
      ->subject('Masa Berlaku Dokumen Acuan Kerja ' . $this->workReferenceDocument->wrd_name . ' Hampir Habis');
  }

  /**
   * Get the array representation of the notification.
   *
   * @param  mixed  $notifiable
   * @return array
   */
  public function toArray($notifiable)
  {
    return [
      'id' => (string) Str::uuid(),
      'module' => 'Masa Berlaku Dokumen Acuan Kerja Hampir Habis',
      'by' => 'PT PGN LNG Indonesia',
      'link' => route('workReference.show', ['id' => $this->workReferenceDocument->id]),
      'message' => 'Dokumen Acuan Kerja dengan nama ' . $this->workReferenceDocument->wrd_name . ' akan segera habis masa berlakunya. Silahkan periksa kembali dokumen tersebut.'
    ];
  }
}
