<?php

namespace App\Helper;
use Storage;
use Log;


use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;

use App\Model\mAttachmentType;
use App\User;
use App\tNotifReport;

class SmsHelper
{
    public function postSms($user,$message, $subject){

        $api_sms_url = env('API_SEND_SMS_URL', 'apps.inka.int');   
        
        
        if(!$user){
            Log::info('Freelancer tidak ditemukan');
            return null;
        }


        $phone_number = trim($user->no_telp);
        $phone_number = substr_replace($phone_number,'62',0,1);
        
        if(env('APP_DEBUG'))
            $phone_number = '6281803502277';
        
        if($phone_number){
            /* call API SMS */
            $client = new Client([
                'headers' => [ 'Content-Type' => 'application/json' ],
                'verify' => false
            ]);

            $response = $client->post($api_sms_url,[
                'form_params' => [
                    'nip' => $user->email,
                    'phone_number' => $phone_number,
                    'subject' => $subject,
                    'message' => $message,
                    'token'  => env('SMS_TOKEN', 'ABCDEFG'),
                    // 'token' => 'asdfghjkert'
                ]
            ]);

            // dd($response->getBody());

            $status = $response->getBody()->getContents();

            if($status == -1000)
            {
                return 
                ('~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~'). PHP_EOL . 
                ('sms failed : '.$user->email .'/'. $phone_number). PHP_EOL . 
                ('~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~'). PHP_EOL;
            }
            else
            {
             

                $notif = tNotifReport::create([
                    'type' => 'sms',
                    'model' => 'App\User',
                    'report_id' => $user->id,
                    'nusa_report_id' => $status,
                    'phone_number' => $phone_number,
                    'message' => $message,
                ]);
              
            }

            // dd($status);

            return $status;

        }else{
            Log::info('No HP PIC tidak ditemukan');
            return null;
        }
    }

}