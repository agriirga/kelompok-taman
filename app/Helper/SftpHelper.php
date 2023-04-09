<?php

namespace App\Helper;
use Storage;

use App\Model\mAttachmentType;

class SftpHelper
{
    /*  
        store sftp file  
    */
    
    public function storeSftp($ext, $filename , $file_content, $document_code){
        // dd($ext, $filename , $document_code, $file_content);
        try{
            Storage::disk('sftp')->put($file_content);                        
            
            $file_exist = Storage::disk('sftp')->exists($filename);
            
            if($file_exist){
                $path = $filename;
            
                $attachment = mAttachmentType::create([
                    'document_code' => $document_code,
                    'document_name' => $filename
                ]);
                
                return $attachment;
            }
            else
                return false;

        }catch(Exception $e){
            return false;
        }
    }
}