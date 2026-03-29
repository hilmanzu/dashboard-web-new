<?php

namespace App\Mail\WRD;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WRDReminder extends Mailable
{
  use Queueable, SerializesModels;

  protected $params;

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
    return $this->view('email.wrd.reminder', [
      'recipient_name' => $this->params['recipient_name'],
      'module_link' => $this->params['module_link'],
      'wrd_name' => $this->params['wrd_name'],
      'end_date' => $this->params['end_date'],
      'diff_in_days' => $this->params['diff_in_days'],
    ]);
  }
}
