<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ChooseFreelancerMail extends Mailable
{
    use Queueable, SerializesModels;
    public $pesan, $pengumuman, $keterangan;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($pesan, $pengumuman, $keterangan)
    {
        $this->pesan = $pesan;
        $this->pengumuman = $pengumuman;
        $this->keterangan = $keterangan;
        // dd($pesan, $keterangan);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Informasi Freelancer PT INKA (Persero) :  ')
            // ->attach($this->file_path)
            ->view('freelance.mail.info_freelance');
    }
}
