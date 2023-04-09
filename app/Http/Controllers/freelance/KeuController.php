<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\DataTables\freelance\JobPublishedKeuDataTable; 

use App\DataTables\freelance\JobPaymentKeuDataTable; 

use App\tFreelancerJobHeader;
use App\tFreelancerJobDetail;
use App\tFreelancerJobApplicant;
use App\tFreelancerJobSkill;
use App\tFreelancerJobDeal;
use App\tFreelancerJobDone;

use Carbon\Carbon;
use Auth;

use App\User;
use App\mProject;
use App\mFreelanceSkill;
use App\tFreelancerJobRevNote;
use App\Helper\AttachmentHelper;

use App\Model\tAttachment;
use App\Model\mAttachmentType;

use DB;
use Alert;

class KeuController extends Controller
{
    private $view = 'freelance.create_job.';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(JobPublishedKeuDataTable $dataTable)
    {
        $type = 'publish';
        return $dataTable->with('type' , $type)->render($this->view .'index',compact('type'));
    }


    public function indexPayment(JobPaymentKeuDataTable $dataTable){
        $type = 'publish';
        return $dataTable->with('type' , $type)->render($this->view .'index',compact('type'));     
    }

    public function viewContract($job_id){
        
        $user = Auth::user();
        
        $job = tFreelancerJobHeader::with('job_upload')->find($job_id);

        $user = Auth::user();
        $user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->first();

        $applicant = tFreelancerJobApplicant::with('job','user')->where('job_id', $job->id)->get();

        $job_detail = tFreelancerJobDetail::with('progress','review')->where('job_id', $job->id)->get();
        $job_skill = tFreelancerJobSkill::where('job_id', $job->id)->get();

        $job_deal = tFreelancerJobDeal::with('user')->where('job_id', $job->id)->first();

        $list_skill = '';
        $is_rev = false;
        $rev_note = null;

        $rev = tFreelancerJobRevNote::where('job_id', $job->id)->where('is_resolved',0)->first();

        if($rev){
            $rev_note = $rev->notes;
        }

        foreach($job_skill as $key => $s){
            $skill = mFreelanceSkill::where('id', $s->skill_id)->first();
            
            if ($key==0){
                $list_skill = $skill->skill_description;
            }else{
                $list_skill = $list_skill.';'.$skill->skill_description;
            }
        }

        $job_dtl = null;

        $applicant_awarded = tFreelancerJobApplicant::with('user')
            ->where('job_id', $job->id)
            ->where('is_awarded',1)->first();

        if($job->job_status_id == 4 ){
            return view('freelance.review_job.keu.show', compact('job','user','user_apply','job_detail', 'job_deal','list_skill','rev_note','job_dtl','applicant_awarded'));           
        }
    }

    public function viewJobDone($job_done_id){
    
        $job_done = tFreelancerJobDone::find($job_done_id);

        $user = Auth::user();
        
        $job = tFreelancerJobHeader::with('job_upload')->find($job_done->job_id);

        $user = Auth::user();
        $user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->first();

        $applicant = tFreelancerJobApplicant::with('job','user')->where('job_id', $job->id)->get();

        $job_detail = tFreelancerJobDetail::with('progress','review')->where('job_id', $job->id)->get();
        $job_skill = tFreelancerJobSkill::where('job_id', $job->id)->get();

        $job_deal = tFreelancerJobDeal::with('user')->where('job_id', $job->id)->first();

        $list_skill = '';
        $is_rev = false;
        $rev_note = null;

        $rev = tFreelancerJobRevNote::where('job_id', $job->id)->where('is_resolved',0)->first();

        if($rev){
            $rev_note = $rev->notes;
        }

        foreach($job_skill as $key => $s){
            $skill = mFreelanceSkill::where('id', $s->skill_id)->first();
            
            if ($key==0){
                $list_skill = $skill->skill_description;
            }else{
                $list_skill = $list_skill.';'.$skill->skill_description;
            }
        }

        $job_dtl = tFreelancerJobDetail::with('progress','review')->where('id', $job_done->job_dtl_id)->first();

        // dd($job_dtl, $job_done);

        $applicant_awarded = tFreelancerJobApplicant::with('user')
            ->where('job_id', $job->id)
            ->where('is_awarded',1)->first();

        // dd($job);

        // if($job->job_status_id == 4 ){
            return view('freelance.payment.keu.show', compact('job_done','job','user','user_apply','job_detail', 'job_deal','list_skill','rev_note','job_dtl','applicant_awarded'));           
        // }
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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


    public function storePayment(Request $request, $id)
    {

        $this->validate($request,[
            'description' => 'required',
            // 'tanggal_selesai' => 'required|after:tanggal_mulai',
        ]);

        $job_done =  tFreelancerJobDone::with('job')->find($id);
        
        if(!is_null($request->file('lampiran_pembayaran'))){ // LAMPIRAN KONTRAK
            
            $file_pembayaran = $request->file('lampiran_pembayaran');
            $helper = new AttachmentHelper();
            $uploaded_type = mAttachmentType::where('document_code', 'KEU_PAYMENT')->first();
                
            $attachment = $helper->saveAttachmentFreelancer($file_pembayaran, $job_done->job , $uploaded_type->id);  

            if($attachment){
                $job_done->update([
                    'payment_attachment_id' => is_null($attachment) ? null : $attachment->id,
                    'catatan_pembayaran' => $request->description
                ]);
            }
        }


       

        
        alert()->success('MEMBUAT PEMBAYARAN',' SUKSES')->persistent('Close');
        return(redirect(route('job_ready_payment.index')));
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
}
