<?php

namespace App\Helper;
use Storage;

use App\Helper\SftpHelper;
use Auth;
use Carbon\Carbon;
use App\Model\tAttachment;
use App\Model\mAttachmentType;
use App\tAttachmentUser;
use App\tPendidikanFormal;
use App\tBahasa;
use App\tPendidikanNonFormal;
use App\User;
use App\tOrganisasi;
use App\tPengalamanKerja;

class AttachmentHelper
{
    public function saveAttachmentFreelancer($file, $job_hdr, $file_type=null){
        $folder = 'file_upload/FREELANCER/'.$job_hdr->id;
        $folder = $folder . '/'.$file_type;


        $uploaded = 0;
        

        if($file){
               try{                    
                    $filename = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());     
                    // $gen = $file->save(storage_path('app/'.$folder));
                    $upload_path = $file->storeAs($folder, $filename);
                    // dd($upload_path, $filename, $ext);
                    
                    $file_attachment = tAttachment::create([
                        'reference_model' => "App/tFreelancerJobHeader",
                        'reference_id' => $job_hdr->id,
                        'document_type_id' => is_null($file_type) ? 1 : $file_type,
                        'file_location' => $upload_path
                    ]);
                    return $file_attachment;
                }
                    // return $file_attachment;
                catch(Exception $e){
                    return null;
                    // dd("Something went wrong");
                    // continue;
                }
            }

    }
    
    
    public function saveAttachmentIjasah($file, $lampiran){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','IJS')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentBahasa($file, $lampiran){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','BHS')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentTrain($file, $lampiran){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','TRN')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentKerja($file, $lampiran){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','WRK')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentOrganisasi($file, $lampiran){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','ORG')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentKtp($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;
        
        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','KTP')->first();
                
                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentFoto($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','FTO')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentRekom($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','KOM')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentPakta($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','PIN')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentPernyataan($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','PER')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentSkck($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','SKCK')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentSehat($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','SSH')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentPengumuman($file, $pengumuman){
        
        $folder = 'pengumuman';

        $uploaded = 0;


        if($file){
            // foreach($files as $file){
                try{                
                    $filename = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());
        
                    
                    $document_code = md5($filename. Auth::user()->id .
                        Carbon::today()->toDateTimeString()).'.'. $ext;
                    $upload_path = $file->storeAs($folder, $filename);

                    $doc_type = mAttachmentType::where('document_code','ANN')->first();

                    $user_attachment = tAttachment::create([
                        'reference_model' => "App\User",
                        'reference_id' => $pengumuman->id,
                        'document_type_id' => $doc_type->id, 
                        'file_location' => $upload_path
                    ]);

                    return $user_attachment;


                }catch(Exception $e){
                    return null;
                    // dd("Something went wrong");
                    // continue;
                }
            }
        // }
    }

    public function saveAttachmentNpwp($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','FREELANCER_NPWP')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentPaktaFree($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','FREELANCER_PI')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function saveAttachmentNda($file, $user){
        
        $user = Auth::user();

        $folder = 'file_upload/';
        $folder = $folder . $user->nik;

        $uploaded = 0;


        if($file){
            try{                
                $filename = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
    
                
                $document_code = md5($filename. Auth::user()->id .
                    Carbon::today()->toDateTimeString()).'.'. $ext;
                $upload_path = $file->storeAs($folder, $filename);

                $doc_type = mAttachmentType::where('document_code','FREELANCER_SP')->first();

                $user_attachment = tAttachment::create([
                    'reference_model' => "App\User",
                    'reference_id' => $user->id,
                    'document_type_id' => $doc_type->id, 
                    'file_location' => $upload_path
                ]);

                return $user_attachment;


            }catch(Exception $e){
                return null;
                // dd("Something went wrong");
                // continue;
            }
        }
    }

    public function getLampiran($user){
        $data = array();

        $attachment_user = tAttachmentUser::with('attachment')->where('user_id',$user->id)->get();
        
        foreach($attachment_user as $us){
            $user_lampiran = array();

            $user_lampiran["file_pribadi"] = trim($us->attachment->file_location);

            array_push($data, $user_lampiran);
        }

        $attachment_formal = tPendidikanFormal::with('attachment')->where('user_id', $user->id)->get();
        
        foreach($attachment_formal as $form){
            $formal_lampiran = array();

            $formal_lampiran["file_pribadi"] = trim($form->attachment->file_location);

            array_push($data, $formal_lampiran);
        }

        $attachment_bahasa = tBahasa::with('attachment')->where('user_id', $user->id)->get();
        
        foreach($attachment_bahasa as $bahasa){
            $bahasa_lampiran = array();

            if(!is_null($bahasa->attachment)){
                $bahasa_lampiran["file_pribadi"] = trim($bahasa->attachment->file_location);

                array_push($data, $bahasa_lampiran);
            }
            
        }
        
        $attachment_non = tPendidikanNonFormal::with('attachment')->where('user_id', $user->id)->get();

        foreach($attachment_non as $non){
            $non_lampiran = array();

            if(!is_null($non->attachment)){
                $non_lampiran["file_pribadi"] = trim($non->attachment->file_location);

                array_push($data, $non_lampiran);
            }
        }

        $attachment_org = tOrganisasi::with('attachment')->where('user_id', $user->id)->get();

        foreach($attachment_org as $org){
            $org_lampiran = array();

            if(!is_null($org->attachment)){
                $org_lampiran["file_pribadi"] = trim($org->attachment->file_location);

                array_push($data, $org_lampiran);
            }
        }

        $attachment_kerja = tPengalamanKerja::with('attachment')->where('user_id', $user->id)->get();

        foreach($attachment_kerja as $kerja){
            $kerja_lampiran = array();

            if(!is_null($kerja->attachment)){
                $kerja_lampiran["file_pribadi"] = trim($kerja->attachment->file_location);

                array_push($data, $kerja_lampiran);
            }
        }
        
        return $data;
    }
}