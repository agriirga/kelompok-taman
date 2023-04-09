<?php

namespace App\Service;

use Illuminate\Support\Facades\Mail;

use Carbon\Carbon;
use App\Mail\ChooseFreelancerMail;


class MailFreelanceGenerator
{
    public function infoFreelance($mail_to,$nama)
    {
        
        $message = ' Dengan Hormat,  <br> ' .
                    'Sehubungan dengan adanya rekrutmen internal PT INKA (Persero), sdr/sdri '
                    . $nama . ' dapat melakukan login menggunakan email yang sudah terdaftar di PT INKA (Persero), 
                    dengan password yaitu tanggal lahir anda. (Format:yyyymmdd, contoh : 20201123)' . 

                    '<br>' . 
                    'Demikian, atas perhatiannya diucapkan terima kasih' .
                    
                    '<br><br><br>' . 
                    '*Email ini dihasilkan otomatis oleh sistem, mohon tidak membalas pada email ini.
                    '; 
        
        try{
            Mail::to($mail_to)
            ->send(new ChooseFreelancerMail($message,$nama));
        } catch(Exception $e){
            console.log('error', $e);
        }
        
    }
}