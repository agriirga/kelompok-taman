<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class KarirMail extends Mailable
{
    use Queueable, SerializesModels;
    public $pesan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($pesan)
    {
        $this->pesan = $pesan;
        // $this->file_path = $file_path;
        // $this->nama_instansi = $nama_instansi;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Informasi Karir PT INKA (Persero) :  ')
            // ->attach($this->file_path)
            ->view('email.info_karir_password');
    }
}
