<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerComplainNotify extends Mailable
{
    use Queueable, SerializesModels;


    /**
     * array will fill by:
     * ['client_name'] = 'PT. XXXX'
     * ['module_link'] = 'http:://localhost/complain/{id}'
     * ['day'] = day to be followed up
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
        return $this->view('email.customer_complain.notify', [
            'client_name' => $this->payload['client_name'],
            'module_link' => $this->payload['module_link'],
            'day' => $this->payload['day'],
            'send_to' => $this->payload['send_to']
        ])
            ->subject('Survey Kepuasan Pelanggan');
    }
}
