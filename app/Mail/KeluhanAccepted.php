<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KeluhanAccepted extends Mailable
{
    use Queueable, SerializesModels;
    private $nama_perusahaan;
    private $keluhan_url;
    private $jangka_waktu;
    private $user_divisi_terkait;
    private $receiver;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nama_perusahaan, $keluhan_url, $jangka_waktu, $user_divisi_terkait, $receiver)
    {
        $this->nama_perusahaan = $nama_perusahaan;
        $this->keluhan_url = $keluhan_url;
        $this->jangka_waktu = $jangka_waktu;
        $this->user_divisi_terkait = $user_divisi_terkait;
        $this->receiver = $receiver;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.keluhan_pelanggan.accepted', ['receiver' => $this->receiver ,'keluhan_url' => $this->keluhan_url, "nama_perusahaan" => $this->nama_perusahaan, "jangka_waktu" => $this->jangka_waktu, "user_divisi_terkait" => $this->user_divisi_terkait]);
    }
}
