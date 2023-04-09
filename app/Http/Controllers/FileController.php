<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\tMeeting;
use App\Model\tAttachment;
use App\tPendidikanFormal;
use App\tBahasa;
use App\tPendidikanNonFormal;
use App\User;
use App\tOrganisasi;
use App\tPengalamanKerja;
use App\Model\mAttachmentType;
use App\tAttachmentUser;
use App\Helper\AttachmentHelper;
use Auth;
use Alert;
use Storage;
use ZipArchive;
use File;

use Illuminate\Support\Facades\Response;

class FileController extends Controller
{
    public function downloadTpa(){
        
        $real_filename = 'Prosedur Pelaksanaan TPA.pdf';
        // $path = explode('___',$path);

        // $folder = $path[0];
        // $filename = $path[1];

        $default_folder = storage_path('app');
        $path = $default_folder. '/pengumuman/tpa.pdf';//.$folder .'/'. $filename; 

        $handler = new \Symfony\Component\HttpFoundation\File\File($path);
        
        $lifetime = 31556926; // One year in seconds
        
        /**
        * Prepare some header variables
        */

        
        $file_time = $handler->getMTime(); // Get the last modified time for the file (Unix timestamp)
        
        $header_content_type = $handler->getMimeType();
        $header_content_length = $handler->getSize();
        $header_etag = md5($file_time . $path);
        $header_last_modified = gmdate('r', $file_time);
        $header_expires = gmdate('r', $file_time + $lifetime);

        $headers = array(
            'Content-Disposition' => 'inline; filename="' ,
            'Last-Modified' => $header_last_modified,
            'Cache-Control' => 'must-revalidate',
            'Expires' => $header_expires,
            'Pragma' => 'public',
            'Etag' => $header_etag
        );

        $headers = array_merge($headers, array(
            'Content-Type' => $header_content_type,
            'Content-Length' => $header_content_length
        ));

        return Response::download($path, $real_filename, $headers);
    }



    /*
        Download file via route 

        @param in -> file_path
        @return response
    */

    public function downloadFile($path,$real_filename){
        
        $path = explode('___',$path);

        $folder = $path[0];
        $filename = $path[1];

        $default_folder = storage_path('app');
        $path = $default_folder. '/'.$folder .'/'. $filename; 

        $handler = new \Symfony\Component\HttpFoundation\File\File($path);
        
        $lifetime = 31556926; // One year in seconds
        
        /**
        * Prepare some header variables
        */

        
        $file_time = $handler->getMTime(); // Get the last modified time for the file (Unix timestamp)
        
        $header_content_type = $handler->getMimeType();
        $header_content_length = $handler->getSize();
        $header_etag = md5($file_time . $path);
        $header_last_modified = gmdate('r', $file_time);
        $header_expires = gmdate('r', $file_time + $lifetime);

        $headers = array(
            'Content-Disposition' => 'inline; filename="' ,
            'Last-Modified' => $header_last_modified,
            'Cache-Control' => 'must-revalidate',
            'Expires' => $header_expires,
            'Pragma' => 'public',
            'Etag' => $header_etag
        );

        $headers = array_merge($headers, array(
            'Content-Type' => $header_content_type,
            'Content-Length' => $header_content_length
        ));

        return Response::download($path, $real_filename, $headers);
    }

    public function downloadFreealncerFile($attachment_id){
        
        $path = explode('___',$path);

        $folder = $path[0];
        $filename = $path[1];

        $default_folder = storage_path('app');
        $path = $default_folder. '/'.$folder .'/'. $filename; 

        $handler = new \Symfony\Component\HttpFoundation\File\File($path);
        
        $lifetime = 31556926; // One year in seconds
        
        /**
        * Prepare some header variables
        */

        
        $file_time = $handler->getMTime(); // Get the last modified time for the file (Unix timestamp)
        
        $header_content_type = $handler->getMimeType();
        $header_content_length = $handler->getSize();
        $header_etag = md5($file_time . $path);
        $header_last_modified = gmdate('r', $file_time);
        $header_expires = gmdate('r', $file_time + $lifetime);

        $headers = array(
            'Content-Disposition' => 'inline; filename="' ,
            'Last-Modified' => $header_last_modified,
            'Cache-Control' => 'must-revalidate',
            'Expires' => $header_expires,
            'Pragma' => 'public',
            'Etag' => $header_etag
        );

        $headers = array_merge($headers, array(
            'Content-Type' => $header_content_type,
            'Content-Length' => $header_content_length
        ));

        return Response::download($path, $real_filename, $headers);
    }

    public function downloadIjasah($pendidikan)
    {
        return abort(403);

        $user = Auth::user();
        
        $pendidikan_formal = tPendidikanFormal::find($pendidikan);
        $attachment = tAttachment::where('id',$pendidikan_formal->attachment_id)->first();
        // dd($pendidikan_formal, $attachment);
        return response()->download(storage_path('app/'.$attachment->file_location));
    }

    public function downloadBahasa($bahasa)
    {
        return abort(403);

        $user = Auth::user();
        
        $pendidikan_bahasa = tBahasa::find($bahasa);
        $attachment = tAttachment::where('id',$pendidikan_bahasa->attachment_id)->first();
        // dd($bahasa, $pendidikan_bahasa, $attachment);
        return response()->download(storage_path('app/'.$attachment->file_location));
    }

    public function downloadTrain($train)
    {
        // return abort(403);

        $user = Auth::user();
        
        $train_non = tPendidikanNonFormal::find($train);
        $attachment = tAttachment::where('id',$train_non->attachment_id)->first();
        
        return response()->download(storage_path('app/'.$attachment->file_location));
    }

    public function downloadWork($work)
    {
        // return abort(403);

        $user = Auth::user();
        
        $work_non = tPengalamanKerja::find($work);
        $attachment = tAttachment::where('id',$work_non->attachment_id)->first();
        
        return response()->download(storage_path('app/'.$attachment->file_location));
    }

    public function downloadOrg($work)
    {
        return abort(403);

        $user = Auth::user();
        
        $org = tOrganisasi::find($work);
        $attachment = tAttachment::where('id',$org->attachment_id)->first();
        
        return response()->download(storage_path('app/'.$attachment->file_location));
    }

    public function downloadRekomendasi()
    {
        return abort(403);

        $file_rekom = 'Formulir Rekomendasi internal.docx';
        
        return response()->download(public_path($file_rekom));
    }

    public function downloadPernyataan()
    {
        return abort(403);

        $file_rekom = 'Form Pernyataan.docx';
        
        return response()->download(public_path($file_rekom));
    }

    public function downloadSuratRekomendasi()
    {
        return abort(403);

        $user = Auth::User();
        $rekomendasi = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 9)->first();

        return response()->download(storage_path('app/'.$rekomendasi->attachment->file_location));
    }

    public function downloadSuratPernyataan()
    {
        return abort(403);

        $user = Auth::User();
        $pernyataan = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 10)->first();

        return response()->download(storage_path('app/'.$pernyataan->attachment->file_location));
    }

    public function downloadKtp($id)
    {
        $user = Auth::User();
        $ktp = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', 2)->first();
        
        return response()->download(storage_path('app/'.$ktp->attachment->file_location));
    }

    public function downloadNpwp($id)
    {
        $user = Auth::User();
        $ktp = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', 18)->first();
        
        return response()->download(storage_path('app/'.$ktp->attachment->file_location));
    }

    public function downloadSuratSehat()
    {
        return abort(403);

        $user = Auth::User();
        $sehat = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 12)->first();
        
        return response()->download(storage_path('app/'.$sehat->attachment->file_location));
    }

    public function downloadSkck()
    {
        return abort(403);

        $user = Auth::User();
        $skck = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 11)->first();
        
        return response()->download(storage_path('app/'.$skck->attachment->file_location));
    }

    public function downloadNda()
    {
        $file_nda = 'Form PERJANJIAN KERAHASIAAN.pdf';
        
        return response()->download(public_path($file_nda));
    }

    public function downloadPerjanjian()
    {
        $file_perjanjian = 'Form PAKTA INTEGRITAS FREELANCER.pdf';
        
        return response()->download(public_path($file_perjanjian));
    }

    public function downloadFileNda($id)
    {
        $user = Auth::User();
        $doc_type = mAttachmentType::where('document_code','FREELANCER_SP')->first();
        $nda = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', $doc_type->id)->first();
        
        return response()->download(storage_path('app/'.$nda->attachment->file_location));
    }

    public function downloadFilePaktaInt($id)
    {
        $user = Auth::User();
        $doc_type = mAttachmentType::where('document_code','FREELANCER_PI')->first();
        $pakta = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', $doc_type->id)->first();
        
        return response()->download(storage_path('app/'.$pakta->attachment->file_location));
    }

    public function UploadAttachment(Request $request){

        // return abort(403);
        
        $user = Auth::user();
        
        $this->validate($request,[
            'attachment' => 'mimes:pdf|max:1000', //KTP
            'attachment_foto' => 'mimes:jpg,jpeg,png|max:1000',
            'attachment_rekomendasi' => 'mimes:pdf|max:1000',
            'attachment_pernyataan' => 'mimes:pdf|max:1000',
            'attachment_skck' => 'mimes:pdf|max:1000',
            'attachment_sehat' => 'mimes:pdf|max:1000',
            'attachment_npwp' => 'mimes:pdf|max:1000',
            'attachment_nda' => 'mimes:pdf|max:1000',
            'attachment_pakta' => 'mimes:pdf|max:1000',
        ]);

        if(!is_null($request->file('attachment'))){ // LAMPIRAN KTP
            
            $doc_type = mAttachmentType::where('document_code','KTP')->first();

            $lampiran_ktp = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',$doc_type->id)->first();
                
            if(is_null($lampiran_ktp)){
                
                $foto = new AttachmentHelper();
            
                $file = $request->attachment;
                $attachment = $foto->saveAttachmentKtp($file, $user);

                $ktp_attachment = new tAttachmentUser();
                $ktp_attachment->attachment_id = $attachment->id;
                $ktp_attachment->user_id = $user->id;
                $ktp_attachment->attachment_type_id = $doc_type->id;
                $ktp_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_ktp->attachment->file_location);
                $foto = new AttachmentHelper();
            
                $file = $request->attachment;
                
                $attachment = $foto->saveAttachmentKtp($file, $user);

                $lampiran_ktp->attachment_id = $attachment->id;
                $lampiran_ktp->save();
            }
        }

        if(!is_null($request->file('attachment_foto'))){ // LAMPIRAN FOTO

            $doc_type = mAttachmentType::where('document_code','FTO')->first();

            $lampiran_foto = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',$doc_type->id)->first();

            if(is_null($lampiran_foto)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_foto;
                $attachment = $foto->saveAttachmentFoto($file, $user);

                $foto_attachment = new tAttachmentUser();
                $foto_attachment->attachment_id = $attachment->id;
                $foto_attachment->user_id = $user->id;
                $foto_attachment->attachment_type_id = $doc_type->id;
                $foto_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_foto->attachment->file_location);
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_foto;
                $attachment = $foto->saveAttachmentFoto($file, $user);

                $lampiran_foto->attachment_id = $attachment->id;
                $lampiran_foto->save();
            }
        }

        if(!is_null($request->file('attachment_rekomendasi'))){ // LAMPIRAN REKOMENDASI

            $lampiran_attachment_rekomendasi = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',9)->first();

            if(is_null($lampiran_attachment_rekomendasi)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_rekomendasi;
                $attachment = $foto->saveAttachmentRekom($file, $user);  

                $doc_type = mAttachmentType::where('document_code','KOM')->first();

                $attachment_rekomendasi = new tAttachmentUser();
                $attachment_rekomendasi->attachment_id = $attachment->id;
                $attachment_rekomendasi->user_id = $user->id;
                $attachment_rekomendasi->attachment_type_id = $doc_type->id;
                $attachment_rekomendasi->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_attachment_rekomendasi->attachment->file_location);
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_rekomendasi;
                $attachment = $foto->saveAttachmentRekom($file, $user);

                $lampiran_attachment_rekomendasi->attachment_id = $attachment->id;
                $lampiran_attachment_rekomendasi->save();
            }
        }

        if(!is_null($request->file('attachment_pernyataan'))){ // LAMPIRAN PERNYATAAN

            $lampiran_attachment_pernyataan = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',10)->first();

            if(is_null($lampiran_attachment_pernyataan)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_pernyataan;
                $attachment = $foto->saveAttachmentPernyataan($file, $user);  

                $doc_type = mAttachmentType::where('document_code','PER')->first();

                $pernyataan_attachment = new tAttachmentUser();
                $pernyataan_attachment->attachment_id = $attachment->id;
                $pernyataan_attachment->user_id = $user->id;
                $pernyataan_attachment->attachment_type_id = $doc_type->id;
                $pernyataan_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_attachment_pernyataan->attachment->file_location);
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_pernyataan;
                $attachment = $foto->saveAttachmentPernyataan($file, $user);

                $lampiran_attachment_pernyataan->attachment_id = $attachment->id;
                $lampiran_attachment_pernyataan->save();
            }
        }

        if(!is_null($request->file('attachment_skck'))){ // LAMPIRAN SKCK

            $lampiran_attachment_skck = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',11)->first();

            if(is_null($lampiran_attachment_skck)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_skck;
                $attachment = $foto->saveAttachmentSkck($file, $user);  

                $doc_type = mAttachmentType::where('document_code','SKCK')->first();

                $skck_attachment = new tAttachmentUser();
                $skck_attachment->attachment_id = $attachment->id;
                $skck_attachment->user_id = $user->id;
                $skck_attachment->attachment_type_id = $doc_type->id;
                $skck_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_attachment_skck->attachment->file_location);
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_skck;
                $attachment = $foto->saveAttachmentSkck($file, $user);

                $lampiran_attachment_skck->attachment_id = $attachment->id;
                $lampiran_attachment_skck->save();
            }
        }

        if(!is_null($request->file('attachment_sehat'))){ // LAMPIRAN SEHAT
            
            $lampiran_attachment_sehat = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',12)->first();
                
            if(is_null($lampiran_attachment_sehat)){
                
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_sehat;
                $attachment = $foto->saveAttachmentSehat($file, $user);  

                $doc_type = mAttachmentType::where('document_code','SSH')->first();

                $sehat_attachment = new tAttachmentUser();
                $sehat_attachment->attachment_id = $attachment->id;
                $sehat_attachment->user_id = $user->id;
                $sehat_attachment->attachment_type_id = $doc_type->id;
                $sehat_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_attachment_sehat->attachment->file_location);

                $foto = new AttachmentHelper();
            
                $file = $request->attachment_sehat;
                $attachment = $foto->saveAttachmentSehat($file, $user);

                $lampiran_attachment_sehat->attachment_id = $attachment->id;
                $lampiran_attachment_sehat->save();
            }
        }

        if(!is_null($request->file('attachment_npwp'))){ // LAMPIRAN NPWP

            $doc_type = mAttachmentType::where('document_code','FREELANCER_NPWP')->first();
            
            $lampiran_attachment_npwp = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',$doc_type->id)->first();
                
            if(is_null($lampiran_attachment_npwp)){
                
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_npwp;
                $attachment = $foto->saveAttachmentNpwp($file, $user);

                $sehat_attachment = new tAttachmentUser();
                $sehat_attachment->attachment_id = $attachment->id;
                $sehat_attachment->user_id = $user->id;
                $sehat_attachment->attachment_type_id = $doc_type->id;
                $sehat_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_attachment_npwp->attachment->file_location);

                $foto = new AttachmentHelper();
            
                $file = $request->attachment_npwp;
                $attachment = $foto->saveAttachmentNpwp($file, $user);

                $lampiran_attachment_npwp->attachment_id = $attachment->id;
                $lampiran_attachment_npwp->save();
            }
        }

        if(!is_null($request->file('attachment_nda'))){ // LAMPIRAN NDA (PERJANJIAN RAHASIA)
            
            $doc_type = mAttachmentType::where('document_code','FREELANCER_SP')->first();
            
            $lampiran_attachment_nda = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',$doc_type->id)->first();
            
            if(is_null($lampiran_attachment_nda)){
                
                $nda = new AttachmentHelper();
            
                $file = $request->attachment_nda;
                $attachment = $nda->saveAttachmentNda($file, $user);

                $nda_attachment = new tAttachmentUser();
                $nda_attachment->attachment_id = $attachment->id;
                $nda_attachment->user_id = $user->id;
                $nda_attachment->attachment_type_id = $doc_type->id;
                $nda_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_attachment_nda->attachment->file_location);

                $nda = new AttachmentHelper();
            
                $file = $request->attachment_nda;
                $attachment = $nda->saveAttachmentNda($file, $user);

                $lampiran_attachment_nda->attachment_id = $attachment->id;
                $lampiran_attachment_nda->save();
            }
        }

        if(!is_null($request->file('attachment_pakta'))){ // LAMPIRAN NDA (PERJANJIAN RAHASIA)
            
            $doc_type = mAttachmentType::where('document_code','FREELANCER_PI')->first();
            
            $lampiran_attachment_pakta = tAttachmentUser::with('attachment')->where('user_id', $user->id)
                ->where('attachment_type_id',$doc_type->id)->first();
            
            if(is_null($lampiran_attachment_pakta)){
                
                $nda = new AttachmentHelper();
            
                $file = $request->attachment_pakta;
                $attachment = $nda->saveAttachmentPaktaFree($file, $user);

                $nda_attachment = new tAttachmentUser();
                $nda_attachment->attachment_id = $attachment->id;
                $nda_attachment->user_id = $user->id;
                $nda_attachment->attachment_type_id = $doc_type->id;
                $nda_attachment->save();
            }else{
                // $delete_lampiran = Storage::delete($lampiran_attachment_pakta->attachment->file_location);

                $nda = new AttachmentHelper();
            
                $file = $request->attachment_pakta;
                $attachment = $nda->saveAttachmentPaktaFree($file, $user);

                $lampiran_attachment_pakta->attachment_id = $attachment->id;
                $lampiran_attachment_pakta->save();
            }
        }

        Alert::success("Berhasil Perbarui Lampiran")->persistent("Close");
        return redirect()->route('profil.user_freelance', $user->id);
    }

    public function downloadZip($id)
    {
        $user = User::find($id);

        $lampiran_helper= new AttachmentHelper();
        
        $lampiran = $lampiran_helper->getLampiran($user);

        $zip = new ZipArchive();
        $zip_name = $user->nip.".zip"; // Zip name
        $zip->open(storage_path($zip_name),  ZipArchive::CREATE);
        foreach ($lampiran as $file_path) {
            // dd($file_path["file_pribadi"]);
            $path = storage_path("app/".$file_path["file_pribadi"]);
            if(file_exists($path)){
                $zip->addFromString(basename($path),  file_get_contents($path));  
            }
        }
        $zip->close();

        return response()->download(storage_path($zip_name))->deleteFileAfterSend(true);
    }

    public function downloadPengumuman($id)
    {
        $lampiran = tAttachment::where('id', $id)->first();
        // dd($lampiran);
        return response()->download(storage_path('app/'.$lampiran->file_location));
    }

    public function deletePengumuman($id){
        
        $lampiran = tAttachment::find($id);
        // dd($id, $lampiran);
        // $delete_lampiran = Storage::delete(storage_path('app/'.$lampiran->file_location));

        $lampiran->delete();

        return redirect()->back();
    }
}
