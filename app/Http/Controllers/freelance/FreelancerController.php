<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


use App\DataTables\freelance\JobPublishedFreelancerDataTable; 
use App\DataTables\freelance\JobAwardedFreelancerDataTable; 
use App\DataTables\freelance\JobReadyBappMrpDataTable;

use Carbon\Carbon;
use App\Helper\AttachmentHelper;
use Auth;

use App\tFreelancerJobHeader;
use App\tFreelancerJobApplicant;
use App\tFreelancerJobDeal;
use App\tFreelancerJobDetail;
use App\tFreelancerJobUploaded;
use App\tFreelancerJobSkill;
use App\tFreelancerJobRevNote;
use App\tFreelancerJobProgress;
use App\mFreelanceSkill;
use App\Model\mAttachmentType;
use App\tFreelancerJobReviewNote;

class FreelancerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(JobPublishedFreelancerDataTable $dataTable)
    {
        $user = Auth::user();

        if($user->is_verified == 1){
            return $dataTable->render('freelance.create_job.index');
        }else{
            return abort(403);
        }
    }


    public function indexMyJob(JobAwardedFreelancerDataTable $dataTable){
        
        $user = Auth::user();
        if($user->is_verified == 1){
            return $dataTable->render('freelance.create_job.index');
        }else{
            return abort(403);
        }
    }

    public function indexBapp(JobReadyBappMrpDataTable $dataTable){

        $user = Auth::user();

        if($user->is_verified == 1){
            return $dataTable->render('freelance.create_job.index');
        }else{
            return abort(403);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }


    public function progressJob($job_dtl_id){
        // dd($id);

        $job_dtl = tFreelancerJobDetail::find($job_dtl_id);

        $job = tFreelancerJobHeader::find($job_dtl->job_id);
        $user = Auth::user();

        $user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->first();

        if(!$user_apply)
            abort(403);

        $job_detail = tFreelancerJobDetail::with('review')->where('job_id', $job->id)->get();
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

        // dd($job_dtl);

        // $job_review = tFreelancerJobReview

        return view('freelance.create_job.show', compact('job','user','user_apply','job_detail', 'list_skill','rev_note','job_deal','job_dtl'));
    }


    public function storeProgress(Request $request, $job_dtl_id){

        $job_detail = tFreelancerJobDetail::find($job_dtl_id);        
        $this->validate($request,[
            'qty_done' => 'required|integer|between:1,'.$job_detail->quantity,
            'description' => 'required'
        ]);

        $job = tFreelancerJobHeader::find($job_detail->job_id);
        
        $progress = tFreelancerJobProgress::where('job_dtl_id', $job_dtl_id)->first();

        if(!$progress){
            $progress = tFreelancerJobProgress::create([
                'job_dtl_id' => $job_dtl_id,
                'job_id' => $job->id , 
                'qty_done' => $request->qty_done,
                'description' => $request->description,
                'status' => 0
            ]);
        }else{
            $progress->update([
                'qty_done' => $request->qty_done,
                'description' => $request->description,
                'status' => 0
            ]);
        }

        if(!is_null($request->file('lampiran_pekerjaan'))){ // LAMPIRAN PROPOSAL
            
            $file_pekerjaan = $request->file('lampiran_pekerjaan');

            $helper = new AttachmentHelper();
            $uploaded_type = mAttachmentType::where('document_code', 'FREELANCER_UPLOAD')->first();
            $attachment = $helper->saveAttachmentFreelancer($file_pekerjaan, $job , $uploaded_type->id);  

            if($attachment){
                $progress->update([
                    'attachment_id' => $attachment->id
                ]);
            }
        }

        alert()->success('MENYIMPAN PROGRES PEKERJAAN',' SUKSES')->persistent('Close');

        return redirect(route('freelancer.show', $job->id));

    }

    public function submitJob(Request $request, $job_id){
        
        $job = tFreelancerJobHeader::find($job_id);
        
        // job uploaded

        $job_upload = tFreelancerJobUploaded::where('job_id', $job_id)->first();


        if(!$job_upload){
            $job_upload = tFreelancerJobUploaded::create([
                'job_id' => $job->id,
                'submit_date' => Carbon::now(),
                'description' => $request->description
            ]);
        }else{
            $job_upload->update([
                'job_id' => $job->id,
                'submit_date' => Carbon::now(),
                'description' => $request->description    
            ]);
        }
        

        $file_pekerjaan = $request->file('lampiran_pekerjaan');
        // dd($file_pekerjaan);

        if(!is_null($request->file('lampiran_pekerjaan'))){ // LAMPIRAN PROPOSAL
            
                $helper = new AttachmentHelper();
                $uploaded_type = mAttachmentType::where('document_code', 'FREELANCER_CONTRACT')->first();
                $attachment = $helper->saveAttachmentFreelancer($file_pekerjaan, $job , $uploaded_type->id);  

                if($attachment){
                    $job_upload->update([
                        'attachment_id' => $attachment->id
                    ]);
                }
        }

        // resolve user note
        $last_review = tFreelancerJobReviewNote::where('job_id', $job_id)->where('is_resolved', 0)->first();
        // dd($last_review);

        if($last_review){
            $last_review->update([
                'is_resolved' => 1
            ]);
        }

        $job->update(['job_status_id' => 5]);
        alert()->success('SUBMIT PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.index'));
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // dd()
        $job_dtl = null;
        $job = tFreelancerJobHeader::with('job_upload','user_review_note')->find($id);
        $user = Auth::user();


        $user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->where('is_awarded',1)->first();

        // dd($user_apply);
        if(!$user_apply)
            abort(403);

        $job_detail = tFreelancerJobDetail::with('progress')->where('job_id', $job->id)->get();
        $job_skill = tFreelancerJobSkill::where('job_id', $job->id)->get();

        // dd($job_detail);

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
        // $applicant_awarded  = null;
        // dd($job_detail);

        return view('freelance.create_job.show', compact('job','user','user_apply','job_detail', 'list_skill','rev_note','job_deal','job_dtl'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


    public function confirmContract(){
        /*
            Konfirmasi Kontrak : 

            t_freelancer_job_applicants , is_accepted :
                0. belum dijawaab
                1. ACCEPT
                -1. REJECT


            jika di reject (-1) maka : 
            A) status t_ppk_hdrs di set : 'job_status_id' => 3
            B) t_freelancer_apllicants yg is_awarded =1 diset is_accepted = -1 AND is_awarded di set   
             
            jika accept (1) maka : 
            A) t_freelancer_apllicants yg is_awarded =1 diset is_accepted = 1
            B) t_ppk_hdrs di set 'job_status_id' => 4
            
        */
    }
}
