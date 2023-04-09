<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class MailLaporan extends Mailable
{
    use Queueable, SerializesModels;
    public $pesan, $response;
    

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($pesan, $response)
    {
        $this->pesan = $pesan;
        $this->response = $response;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this->view('view.name');
        return $this->subject('NOTIF MAIL WHISTLE BLOWING INKA')
            // ->attach($this->filepath)
            ->view('email.mail_notif');
    }
}
