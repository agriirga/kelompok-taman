<?php

namespace App\Helper;
use Storage;

use App\tTrainingAttachment;
use App\tTrainingHdrFile;
use App\tTrainingDtlFile;

use App\Helper\SftpHelper;
use Auth;
use Carbon\Carbon;

use App\tProdProgressAttachment;
use App\tProdProgress;

use App\Model\tAttachment;

class MeetingHelper
{
   
    public function generateMeetingCode($length = 5) {
        
        $randomString = substr(str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', mt_rand(1,10))), 1, $length);
        
        return $randomString;
    }


    public function saveAttachment($file, $meeting){
        $folder = 'file_upload/visit/';
        $folder = $folder . $meeting->id;

        $uploaded = 0;


        if($file){
            // foreach($files as $file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);


                $meeting_attachment = tAttachment::create([
                    'reference_model' => "App\Model\tMeeting",
                    'reference_id' => $meeting->id,
                    'document_type_id' => 1,
                    'file_location' => $upload_path
                ]);

                return $meeting_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
            // }
        }
    }


    public function saveAttachmentMeeting($file, $meeting_id){
        
        $sftpHelper = new SftpHelper();
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = $file->getClientOriginalName();
        
        $document_code = md5($filename. Auth::user()->id .
            Carbon::today()->toDateTimeString()).'.'. $ext;
        $file_content = file_get_contents($file);
        // dd($ext, $filename, $file_content);
        // $path_from_root = 'attachment';
        
        $attachment = $sftpHelper->storeSftp(
            $ext, $filename , $file_content, $document_code
        );

        dd($attachment);

        if($attachment){

            try{
                $meeting_attachment = tAttachment::create([
                    'meeting_id' => $meeting_id,
                    'document_type_id' => $attachment->id,
                    'file_location' => $filename
                ]);
                
            }catch(Exception $ex){
                dd($ex);
            }

        }else{
            dd('failed to store attachment');
        }
        // dd($attachment);
        return ($meeting_attachment->meeting_id);
    }
    
    /*public function deleteAttachment($train_attachment_id){
        dd($train_attachment_id);
    }*/
}