<?php

namespace App\Mail\Survey;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SurveyReminder extends Mailable
{
  use Queueable, SerializesModels;

  protected $params;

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
   * Create a new message instance.
   *
   * @return void
   */
  public function __construct($params)
  {
    $this->params = $params;
  }

  /**
   * Build the message.
   *
   * @return $this
   */
  public function build()
  {
    return $this
      ->subject('Survey Kepuasan Pelanggan PGN LNG Semester ' . $this->getCurrentSemester() . ' ' . date('Y'))
      ->view('email.survey.reminder', [
        "recipient_name" => $this->params['recipient_name'] ?? '-',
        "current_semester" => $this->getCurrentSemester(),
        "current_year" => date('Y'),
        "survey_name" => $this->params['survey_name'] ?? '-',
        "module_link" => $this->params['module_link'] ?? '-',
      ]);
  }
}
