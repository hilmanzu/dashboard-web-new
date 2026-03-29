<?php

namespace App\Mail;

use App\Models\Keluhan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KeluhanFixed extends Mailable
{
    use Queueable, SerializesModels;
    private $nama_perusahaan;
    private $keluhan_url;
    private $division;
    private $receiver;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nama_perusahaan, $keluhan_url, $division, $receiver)
    {
        $this->nama_perusahaan = $nama_perusahaan;
        $this->keluhan_url = $keluhan_url;
        $this->division = $division;
        $this->receiver = $receiver;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.keluhan_pelanggan.fixed', ['receiver' => $this->receiver,'keluhan_url' => $this->keluhan_url, "nama_perusahaan" => $this->nama_perusahaan, "division" => $this->division]);
    }
}
