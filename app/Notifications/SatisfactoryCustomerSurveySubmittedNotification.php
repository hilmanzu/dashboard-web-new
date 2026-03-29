<?php

namespace App\Notifications;

use App\Mail\CustomerSatisfactorySubmit;
use App\Models\SurveyCustomer;
use App\Models\SurveyResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SatisfactoryCustomerSurveySubmittedNotification extends Notification
{
    use Queueable;

    public SurveyResponse $surveyResponse;


    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(SurveyResponse $payload)
    {
        $this->surveyResponse = $payload;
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
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $client = $this->surveyResponse->user->name;
        $survey = $this->surveyResponse->survey_name;
        return [
            'survey_response_id' => $this->surveyResponse->id,
            'module' => "Menerima Survey Kepuasan Pelanggan - " . $survey,
            'link' => route('survey.index'),
            'by' => $client,
        ];
    }
}
