<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerSatisfactorySecondSemesterReminder extends Mailable
{
    use Queueable, SerializesModels;

    protected $payload;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($payload)
    {
        $this->payload = $payload;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.customer_satisfactory.remaining_second_semester', [
            'year' => $this->payload['year'],
            'team_name' => $this->payload['team_name'],
            'module' => $this->payload['module'],
            'module_link' => $this->payload['module_link']
        ])
            ->subject('Survey Kepuasan Pelanggan');
    }
}
