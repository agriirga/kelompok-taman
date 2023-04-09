<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\freelance\JobReadyBappMrpDataTable; 
use App\tFreelancerJobHeader;
use App\tFreelancerJobApplicant;
use App\tFreelancerJobDeal;

use Carbon\Carbon;
use App\Helper\AttachmentHelper;
use App\Helper\FreelanceHelper;
use Auth;
use DB;
use PDF;

use App\tFreelancerJobDetail;
use App\tFreelancerJobReview;
use App\tFreelancerJobSkill;
use App\tFreelancerJobRevNote;
use App\tFreelancerJobDone;
use App\mFreelanceSkill;
use App\tDocPrintLog;
use App\Model\mAttachmentType;
use App\mTtdPejabat;


class MrpKontrakController extends Controller
{
   public function storeContract(Request $request, $job_id){
        $this->validate($request,[
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required|after:tanggal_mulai',
        ]);

        $job = tFreelancerJobHeader::find($job_id);
        $freelancer_awarded = tFreelancerJobApplicant::where('job_id', $job_id)->where('is_awarded',1)->first();

        // dd($job, $freelancer_awarded);

        $job_deal = tFreelancerJobDeal::create([
            'job_id' => $job->id,
            'freelancer_id' => $freelancer_awarded->user_id,
            'awarded_date' => Carbon::now(),
            'contract_date' => Carbon::now(),
            'start_date' => $request->tanggal_mulai,
            'finish_date' => $request->tanggal_selesai,
        ]);

        if(!is_null($request->file('lampiran_kontrak'))){ // LAMPIRAN KONTRAK
            
            $file_kontrak = $request->file('lampiran_kontrak');
            $helper = new AttachmentHelper();
            $uploaded_type = mAttachmentType::where('document_code', 'FREELANCER_CONTRACT')->first();
                
            $attachment = $helper->saveAttachmentFreelancer($file_kontrak, $job , $uploaded_type->id);  

            if($attachment){
                $job_deal->update([
                    'contract_attachment_id' => $attachment->id
                ]);
            }
        }

        // update job status 
        $job_code = $this->generateJobCodeContracted();
        
        // update job code 
        $job->update([
            // ini di comment, karena keputusan melalui freelancer untuk ACCEPT PEKERJAAN tersebut 

            'job_status_id' => 4,
            'job_code' => $job_code
        ]);


        alert()->success('MEMBUAT KONTRAK',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.index', $job->id));
   }


   public function generateJobCodeContracted(){
        $year = Carbon::now(7)->format('y');
        $month = Carbon::now(7)->format('m');

        $doc_count = tFreelancerJobHeader::where('job_status_id','>',3)
            ->whereYear('request_date', Carbon::now(7)->year)->count();

        $doc_count = str_pad($doc_count+1, 5, '0', STR_PAD_LEFT);;
        $job_code = 'KF'. $month. $year. $doc_count;

        return $job_code;
   }

   public function viewContract($job_id){
        
        $job = tFreelancerJobHeader::find($job_id);
        $user = Auth::user();

        //$user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->first();
        //$applicant = tFreelancerJobApplicant::with('job','user')->where('job_id', $job->id)->get();

        $job_detail = tFreelancerJobDetail::with('progress','job_done')->where('job_id', $job->id)->get();
        $job_skill = tFreelancerJobSkill::where('job_id', $job->id)->get();

        $list_skill = '';
        $is_rev = false;
        $rev_note = null;

        


        foreach($job_skill as $key => $s){
            $skill = mFreelanceSkill::where('id', $s->skill_id)->first();
            
            if ($key==0){
                $list_skill = $skill->skill_description;
            }else{
                $list_skill = $list_skill.';'.$skill->skill_description;
            }
        }

        $job_deal = tFreelancerJobDeal::with('user')->where('job_id', $job->id)->first();
        // dd($job_deal);

        $applicant_awarded = tFreelancerJobApplicant::with('user')
        ->where('job_id', $job->id)
        ->where('is_awarded',1)->first();
        
        return view('freelance.create_job.show', compact('applicant_awarded','job','user','job_detail', 'list_skill','rev_note','job_deal','job_done'));

   }

   public function showBapp($bapp_id){
    
        $bapp = tFreelancerJobDone::with('job.user','job_dtl','job_review')->find($bapp_id);
        
        $freelancer = tFreelancerJobDeal::with('user')->where('job_id', $bapp->job->id)->first();
        
        // add print log

        $print_log = tDocPrintLog::create([
            'user_id' => Auth::id(),
            'document_keyword' => 'bapp_job-done',
            'document_id' => $bapp->id,
            'action_at' => Carbon::now(7)
        ]);

        $ttd_freelancer = route('ttd.verifikasi', ['BAPP',base64_encode($freelancer->user->email),base64_encode($bapp->bapp_number)]);
        $ttd_mrp = route('ttd.verifikasi', ['BAPP',base64_encode('mrp@inka.com'),base64_encode($bapp->bapp_number)]);
        $ttd_user = route('ttd.verifikasi', ['BAPP',base64_encode($bapp->job->user->email),base64_encode($bapp->bapp_number)]);

        $pdf = PDF::loadView('freelance.bapp.bapp_print', 
            compact('bapp','freelancer','ttd_freelancer','ttd_mrp','ttd_user'));

        $pdf->setPaper('A4', 'potrait');
        $pdf->getDomPDF()->set_option("enable_php", true);
            
        return $pdf->stream('BAPP.pdf');
   }


   public function CreateBapp($id){
    

    $create_item_job = tFreelancerJobReview::with('job','job_dtl')->find($id);
   
    // dd($create_item_job);
    
    $job = tFreelancerJobHeader::find($create_item_job->job->id);

    /*
    $pdf = PDF::loadView('freelance.bapp.bapp', compact('job'));
        
        $pdf->setPaper('A4', 'potrait');
        $pdf->getDomPDF()->set_option("enable_php", true);
        
        return $pdf->stream('BAPP.pdf');

    */

    $user = Auth::user();

    //$user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->first();
    //$applicant = tFreelancerJobApplicant::with('job','user')->where('job_id', $job->id)->get();

    $job_detail = tFreelancerJobDetail::where('job_id', $job->id)->get();
    $job_skill = tFreelancerJobSkill::where('job_id', $job->id)->get();

    $list_skill = '';
    $is_rev = false;
    $rev_note = null;

    


    foreach($job_skill as $key => $s){
        $skill = mFreelanceSkill::where('id', $s->skill_id)->first();
        
        if ($key==0){
            $list_skill = $skill->skill_description;
        }else{
            $list_skill = $list_skill.';'.$skill->skill_description;
        }
    }

    $applicant_awarded = tFreelancerJobApplicant::with('user')
        ->where('job_id', $job->id)
        ->where('is_awarded',1)->first();

    $job_deal = tFreelancerJobDeal::with('user')->where('job_id', $job->id)->first();
    
    // dd($job);
//  App\mTtdPejabat::where('is_active',1)
// ->where('scope','TTD_MRP')

    $list_pejabat = mTtdPejabat::select(DB::raw('CONCAT(nama_pejabat," - ",
        deskripsi_jabatan) as nama_pejabat'), 'id as id')
        ->where('is_active','<>',0)->get();
        
    return view('freelance.bapp.mrp.show',
        compact('job','user','job_detail', 'list_skill','rev_note','job_deal',
        'create_item_job','applicant_awarded','list_pejabat'));

   }


   public function indexBapp(JobReadyBappMrpDataTable $dataTable){
        $fh = new FreelanceHelper();
        $fh->getFreelanceCount();

        $type = 'contract';
        // dd('test');
        return $dataTable->with('type' , $type)->render('freelance.create_job.index',compact('type'));
   }

    public function generateBappCode(){

        $year = Carbon::now(7)->format('y');
        $doc_count = tFreelancerJobDone::whereYear('bapp_date',Carbon::now(7)->year)->count();
        $doc_count = str_pad($doc_count+1, 5, '0', STR_PAD_LEFT);;
        $bapp_number = 'BA' . $year. $doc_count; 
        
        return $bapp_number;
    }

   public function storeBapp(Request $request, $job_review_id){

        // dd($request, $job_review_id);

        $this->validate($request,[
            'pejabat_mrp' => 'required'
        ]);

        $pejabat = mTtdPejabat::find($request->pejabat_mrp);
        $job_review = tFreelancerJobReview::with('job', 'job_dtl')->find($job_review_id);
        
        $bapp_code = $this->generateBappCode();
        $bapp = tFreelancerJobDone::where('job_review_id', $job_review_id)->first();
        
        if(!$bapp){
            $bapp = tFreelancerJobDone::create([
                'job_id' => $job_review->job->id,
                'job_dtl_id' => $job_review->job_dtl->id,
                'job_review_id' => $job_review_id,
                'bapp_number' => $bapp_code,
                'bapp_date' => Carbon::now(),
                'nama_pejabat_mrp' => $pejabat->nama_pejabat,
                'deskripsi_jabatan' => $pejabat->deskripsi_jabatan,
                'nomor_agenda' => $request->nomor_agenda,
            ]);
        }else{
            $bapp->update([
                'job_id' => $job_review->job->id,
                'job_dtl_id' => $job_review->job_dtl->id,
                'job_review_id' => $job_review_id,
                'bapp_number' => $bapp_code,
                'bapp_date' => Carbon::now(),
                'nama_pejabat_mrp' => $pejabat->nama_pejabat,
                'deskripsi_jabatan' => $pejabat->deskripsi_jabatan,
                'nomor_agenda' => $request->nomor_agenda,
            ]);
        }

        alert()->success('MEMBUAT BAPP',' SUKSES')->persistent('Close');
        return redirect(route('job_ready_bapp.index'));
   }

   public function editContract($job_deal_id){

        $job_deal = tFreelancerJobDeal::with('user')->where('job_id', $job_deal_id)->first();
        // dd($job_deal);
        return view('freelance.create_contract.mrp.edit')->with(compact('job_deal', 'job_deal_id'));
   }

   public function updateContract(Request $request, $job_deal_id){
        $job_deal = tFreelancerJobDeal::with('user')->where('id', $job_deal_id)->first();
        
        $job = tFreelancerJobHeader::find($job_deal->job_id)->first();

        if(!is_null($request->file('lampiran_kontrak'))){ // LAMPIRAN KONTRAK
            
            $file_kontrak = $request->file('lampiran_kontrak');
            $helper = new AttachmentHelper();
            $uploaded_type = mAttachmentType::where('document_code', 'FREELANCER_CONTRACT')->first();
                
            $attachment = $helper->saveAttachmentFreelancer($file_kontrak, $job , $uploaded_type->id);  

            if($attachment){
                $job_deal->update([
                    // 'start_date' => $request->tanggal_mulai,
                    // 'finish_date' => $request->tanggal_selesai,
                    'contract_attachment_id' => $attachment->id,
                ]);
            }
        }

        $job_deal->update([
            'start_date' => $request->start_date,
            'finish_date' => $request->finish_date
        ]);

        alert()->success(' MERUBAH KONTRAK ',' SUKSES')->persistent('Close');

        return redirect()->route('mrp_kontrak.view_contract', $job_deal->job_id);
   }
}
