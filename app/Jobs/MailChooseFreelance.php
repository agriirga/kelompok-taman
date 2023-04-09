<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\ChooseFreelancerMail;
use Illuminate\Support\Facades\Mail;

class MailChooseFreelance implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $name, $job_title, $link, $email;
    
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($name, $job_title, $link, $email)
    {
        $this->name = $name;
        $this->job_title = $job_title;
        $this->link = $link;
        $this->email = $email;
        // dd($name, $job_title, $email);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $message = 'Selamat, sdr / sdri atas nama : ' . $this->name . ' anda sudah dipilih menjadi Freelancer pada pekerjaan ' 
            .$this->job_title;

        $pengumuman = 'Silahkan login dan cek pada web Freelancer PT INKA (Persero) dengan link sebagai berikut ' . $this->link ;

        $keterangan = 'Email ini dihasilkan oleh sistem Freelancer PT INKA (Persero) sebagai media pemberitahuan, 
                        Mohon tidak membalas email ini';
        // $label_link = 'Lihat Informasi NCR';

        $mail_to = trim($this->email);
        // dd($message, $keterangan);
        try{
            Mail::to($mail_to)
                ->send(new ChooseFreelancerMail($message, $pengumuman, $keterangan));
        }catch(Exception $e){
            dd($e);    
        }
    }
}
