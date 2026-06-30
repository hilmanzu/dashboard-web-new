<?php

namespace App\Notifications\Survey;

use App\Mail\Survey\SurveyReminder;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Str;

class SurveyReminderNotification extends Notification
{
  use Queueable;

  public Survey $survey;

  /**
   * Create a new notification instance.
   *
   * @return void
   */
  public function __construct(Survey $survey)
  {
    $this->survey = $survey;
  }

  protected function getCurrentSemester()
  {
    // semester 1 = 1 Januari - 30 Juni
    // semester 2 = 1 Juli - 31 Desember

    $currentMonth = date('m');

    if ($currentMonth >= 1 && $currentMonth <= 6) {
      return 1;
    } else {
      return 2;
    }
  }

  /**
   * Get the notification's delivery channels.
   *
   * @param mixed $notifiable
   * @return array
   */
  public function via($notifiable)
  {
    // Persist the in-app (database) notification first so it is still recorded
    // even if the mail transport subsequently fails/throttles.
    return ['database', 'mail'];
  }

  protected function getUserName(User $user)
  {
    $name = '';
    if ($user->userInfo->type == 1) {
      $name = $user->name . " (" . $user->userInfo->division->name . ")";
    } else if ($user->userInfo->type == 2) {
      $name = $user->name . " (" . $user->company->name . ")";
    } else {
      $name = $user->name;
    }

    return $name;
  }

  /**
   * Get the mail representation of the notification.
   *
   * @param  mixed  $notifiable
   * @return \Illuminate\Notifications\Messages\MailMessage
   */
  public function toMail($notifiable)
  {
    return (new SurveyReminder(
      [
        "recipient_name" => $notifiable->name,
        "survey_name" => $this->survey->name,
        "module_link" => route('survey.responseAnswer', ['surveyId' => $this->survey->id])
      ]
    ))
      ->to($notifiable->email)
      ->cc([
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
    return [
      'id' => (string) Str::uuid(),
      'module' => 'Survey',
      'by' => 'PT PGN LNG Indonesia',
      'link' => route('survey.responseAnswer', ["surveyId" => $this->survey->id]),
      'message' => 'Mohon mengisi ' . $this->survey->name . ' PGN LNG Semester ' . $this->getCurrentSemester() . ' ' . date('Y')
    ];
  }
}
