<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\tFreelancerJobDone;

use Auth;

class TtdController extends Controller
{
    public function verifikasi($type_dokumen, $base64_email, $base64_nomor_dokumen = null){
        
        $nomor_dokumen = null;
        if(!is_null($base64_nomor_dokumen))
            $nomor_dokumen = base64_decode($base64_nomor_dokumen);
        else
            abort(404);

        
        $bapp = tFreelancerJobDone::with('job.user','job.awarded.user','job_review')
            ->where('bapp_number', $nomor_dokumen)->first();

        if(!$bapp)
            abort(404);

        $is_valid_freelancer = false;
        $email = base64_decode($base64_email);

        if(Auth::user()->hasRole('freelance')){
            
            if($email == $bapp->job->awarded->user->email  )
                $is_valid_freelancer = true;
            else 
                abort(403);

            // dd($is_valid_freelancer);
        }
    
        // dd($bapp, $is_valid_freelancer);

        $user_inka = $bapp->job->user;
        
        if(!is_null($bapp->job_review->submit_user_ok_at))
            $ttd_freelancer = $bapp->job->awarded->user->name .' / '. $bapp->job_review->submit_user_ok_at->format('d-m-Y');
        else
            $ttd_freelancer = $bapp->job->awarded->user->name;
        
        if(!is_null($bapp->job_review->review_ok_at))
            $ttd_user = $bapp->job->user->name .' / '. $bapp->job_review->review_ok_at->format('d-m-Y') ;
        else
            $ttd_user = $bapp->job->user->name;
            
        $ttd_mrp = $bapp->nama_pejabat_mrp .' / '.$bapp->bapp_date->format('d-m-Y')  ;


        // echo route('ttd.verifikasi', ['BA',base64_encode($base64_email),base64_encode($base64_email)]);
        return view('freelance.verifikasi_ttd.bapp',
            compact('ttd_freelancer','ttd_user','ttd_mrp','bapp'));
    }
}
