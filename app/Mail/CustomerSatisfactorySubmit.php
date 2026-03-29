<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerSatisfactorySubmit extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * array will fill by:
     * ['system_name'] = 'LNG Management System (LMS)'
     * ['module_link'] = 'http:://localhost/complain/{id}'
     * ['send_to'] =  send to email address
     */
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
        return $this->view('email.customer_satisfactory.submit', [
            'system_name' => $this->payload['system_name'],
            'module_link' => $this->payload['module_link'],
            'send_to' => $this->payload['send_to']
        ])
            ->subject('Survey Kepuasan Pelanggan');
    }
}
