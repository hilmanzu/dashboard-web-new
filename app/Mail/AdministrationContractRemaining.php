<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdministrationContractRemaining extends Mailable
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
        $remaining_time = $this->params['remaining_time'] ?? '-';
        $total_document = $this->params['total_document'] ?? 0;
        $doc_name = $this->params['doc_name'] ?? '-';
        $monthsFromNow = $this->params['monthsFromNow'] ?? 1;
        $module_link = $this->params['module_link'] ?? '-';
        return $this
            ->subject('Administrasi Kontrak')
            ->view('email.administration_contract.reminder',
                ['remaining_time' => $remaining_time,
                    'doc_name' => $doc_name,
                    'monthsFromNow' => $monthsFromNow,
                    'total_document' => $total_document,
                    'module_link' => $module_link]);
    }
}
