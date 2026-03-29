<?php

namespace App\Notifications;

use App\Mail\CustomerSatisfactoryFirstSemesterReminder;
use App\Mail\CustomerSatisfactorySecondSemesterReminder;
use App\Models\Survey;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SatisfactoryCustomerSurveyReminderSecondNotification extends Notification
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

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $payload = [
            'year' => date('Y'),
            'module_link' => route('survey.index'),
            'module' => $this->survey->name,
            'team_name' => 'LNG System Management (LSM)'
        ];
        return (new CustomerSatisfactorySecondSemesterReminder($payload))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {

        return [

            'id' => $this->survey->id,
            'by' => "admin",
            'module' => 'Survey Kepuasan Pelanggan - ' . $this->survey->name,
            'survey_name' => $this->survey->name,
            'created_at' => now()
        ];
    }
}
