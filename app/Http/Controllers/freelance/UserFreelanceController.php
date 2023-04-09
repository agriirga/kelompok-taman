<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\DataTables\freelance\JobDtlDataTable; 
use App\DataTables\freelance\JobPublishedFreelancerDataTable;

use App\tFreelancerJobApplicant;
use App\tFreelancerJobDeal;
use App\tFreelancerJobHeader;
use App\tFreelancerJobDetail;
use App\tFreelancerJobSkill;
use App\tFreelancerUserSkill;
use App\mFreelanceSkill;
use App\User;
use App\tFreelancerJobReview;
use App\tFreelancerJobReviewNote;
use App\tFreelancerJobProgress;
use App\mBank;
use App\tAttachmentUser;
use App\tPengalamanKerja;
use App\tPendidikanNonFormal;
use App\Model\mAttachmentType;
use Storage;

// use App\tPendidikanNonFormal;

use App\Helper\SmsHelper;
use App\Helper\FreelanceHelper;

use Auth;
use Carbon\Carbon;

/* untuk User INKA  */
class UserFreelanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(JobPublishedFreelancerDataTable $dataTable)
    {
        return $dataTable->render('freelance.create_job.index');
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
        $user = User::find($id);

        $user_skill = tFreelancerUserSkill::where('user_id', $id)->get()->pluck('skill_id')->toArray();

        // dd($user, $user_skill);
        return view('user_freelance.edit')->with(compact('user','user_skill'));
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
        $this->validate($request,[
            'skills'=> 'required',
            'skills.*'=> 'required|exists:m_freelance_skills,id',
            'no_telp' => 'required'
        ]);
        
        $user = User::with('bank')->find($id);
        
        $user->update([
            'name' => $request->name,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'bank_id' => $request->bank_id,
            'no_rek' => $request->no_rek,
            'name_rek' => $request->name_rek,
            'npwp' => $request->npwp,
        ]);

        /* add skill  */

        foreach($request->skills as $skill){
            $user_skill = tFreelancerUserSkill::where('user_id', $user->id)->where('skill_id', $skill)->first();

            if(!$user_skill){
                $user_skill = tFreelancerUserSkill ::create([
                    'user_id' => $user->id,
                    'skill_id' => $skill
                ]);
            }
        }

        /* delete old skill, jika ada update */

        $user_skill_del = tFreelancerUserSkill ::where('user_id', $user->id)->whereNotIn('skill_id', $request->skills)->delete();

        alert()->success(' MERUBAH PROFIL ',' SUKSES')->persistent('Close');

        return redirect()->route('profil.user_freelance', $user->id);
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

    public function approveJob($id){

        $user = Auth::user();

        $job = tFreelancerJobApplicant::create([
            'job_id' => $id,
            'user_id' => $user->id
        ]);

        $job = tFreelancerJobHeader::find($id);

        alert()->success(' BERHASIL APPLY PEKERJAAN ',' SUKSES')->persistent('Close');
        
        return redirect(route('freelance_job.show', $id));
    }

    public function publishJob($job_id){
        
        $job = tFreelancerJobHeader::find($job_id);

        $job->update(['job_status_id' => 2]);

        return redirect(route('freelance_job.index'));
    }




    public function reviewJob($job_dtl_id){
        // dd($job_dtl_id);

        $job_dtl = tFreelancerJobDetail::find($job_dtl_id);
        $job = tFreelancerJobHeader::find($job_dtl->job_id);
        // dd($job);
        $user = Auth::user();

        // $user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->first();

        // if(!$user_apply)
        //     abort(403);

        $job_detail = tFreelancerJobDetail::with('progress','review')->where('job_id', $job->id)->get();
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
        $applicant_awarded = null;


        return view('freelance.review_job.user_inka.show', 
            compact('applicant_awarded','job','user','job_detail', 'list_skill','rev_note','job_deal','job_dtl'));
    }

    public function storeReview(Request $request, $job_dtl_id){
    
        $job_progress = tFreelancerJobProgress::where('job_dtl_id',$job_dtl_id)->first();

        // dd($request, $job_dtl, $job_progress);

        $this->validate($request,[
            // 'qty_ok' => 'required',
            'qty_ok' => 'required|integer|between:0,'.$job_progress->qty_done,
        ]);

        $job_dtl = tFreelancerJobDetail::find($job_dtl_id);

       
        $job = tFreelancerJobHeader::find($job_dtl->job_id);


        $submit_ok = null;

        if($request->status == 1){
            $submit_ok = $job_progress->updated_at;
        }

        $job_progress->update([
            'status' => $request->status
        ]);


        $review = tFreelancerJobReview::where('job_id', $job->id)->where('job_dtl_id', $job_dtl->id)->first();

        if(!$review){
            $review = tFreelancerJobReview::create([
                'job_id' => $job->id,
                'job_dtl_id' => $job_dtl->id,
                'qty_ok' => $request->qty_ok,
                'review_desc' => $request->description
            ]);
        }else{
            $review->update([
                'job_id' => $job->id,
                'job_dtl_id' => $job_dtl->id,
                'qty_ok' => $request->qty_ok,
                'review_desc' => $request->description
            ]);
        }
    
        // jika sudah ok, catat timestamp submit serta review 

        if($request->status == 1){
            $review->update([
                'submit_user_ok_at' => $submit_ok,
                'review_ok_at' => Carbon::now(),
            ]);
        }


        alert()->success('BERHASIL REVIEW PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.show', $job->id));        
    }

    public function submitReview(Request $request, $job_id){
        // dd($request);
        $this->validate($request,[
            // 'description' => 'required',
            'status' => 'required',
        ]);

        if($request->status == 0){
            $this->validate($request,[
                'description' => 'required',
                'status' => 'required',
            ]); 
        }

        $job= tFreelancerJobHeader::find($job_id);

        $job->update(['job_status_id' => $request->status]);

        // dd($job, $request->status);
        $rev_note = null;
        if($request->status == 0){
            $rev_note = tFreelancerJobReviewNote::create([
                'job_id' => $job_id,
                'review_notes' => $request->description,
                'is_resolved' => 0 
            ]);
        }


        // dd($request);

        alert()->success('BERHASIL REVIEW PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.show', $job->id));  
    }



    public function viewPilihFreelancer($freelancer_id, $job_id){
        // dd($freelancer_id, $job_id);

        $user = Auth::user();
        // dd($user);
        $pic = null;
        $pic_ktp = null;

        $job = tFreelancerJobHeader::find($job_id);
    
        $foto = tAttachmentUser::with('user','attachment')->where('user_id', $freelancer_id)->where('attachment_type_id', 7)->first();
        if(!is_null($foto)){
            $pic = Storage::get($foto->attachment->file_location);
        }

        $ktp = tAttachmentUser::with('user','attachment')->where('user_id', $freelancer_id)->where('attachment_type_id', 2)->first();
        if(!is_null($ktp)){
            $pic_ktp = Storage::get($ktp->attachment->file_location);
        }

        $npwp = tAttachmentUser::with('user','attachment')->where('user_id', $freelancer_id)->where('attachment_type_id', 18)->first();
        if(!is_null($npwp)){
            $pic_npwp = Storage::get($npwp->attachment->file_location);
        }

        $doc_pakta_int = mAttachmentType::where('document_code','FREELANCER_PI')->first();
        $pakta_int = tAttachmentUser::with('user','attachment')->where('user_id', $freelancer_id)->where('attachment_type_id', $doc_pakta_int->id)->first();
        if(!is_null($pakta_int)){
            $pic_pakta_int = Storage::get($pakta_int->attachment->file_location);
        }

        $doc_nda = mAttachmentType::where('document_code','FREELANCER_SP')->first();
        $nda = tAttachmentUser::with('user','attachment')->where('user_id', $freelancer_id)->where('attachment_type_id', $doc_nda->id)->first();
        if(!is_null($nda)){
            $pic_nda = Storage::get($nda->attachment->file_location);
        }

        $kerja = tPengalamanKerja::where('user_id',$freelancer_id)->get();
        $kerja_count = tPengalamanKerja::where('user_id',$freelancer_id)->count();

        $sertifikat = tPendidikanNonFormal::where('user_id',$freelancer_id)->get();
        $sertifikat_count = tPendidikanNonFormal::where('user_id',$freelancer_id)->count();

        $user_skill = tFreelancerUserSkill::with('skill')->where('user_id', $freelancer_id)->get();
    

        $user_freelance = User::find($freelancer_id);

        return view('freelance.pilih_freelancer.user_inka.index')->with(compact('job','user','kerja','user_freelance',
                                                        'kerja_count','pic','foto','ktp',
                                                        'pic_ktp','user_skill','npwp','sertifikat',
                                                        'sertifikat_count','pakta_int','nda'));
    }

    public function storePilihFreelancer(Request $request, $user_id, $job_id){
        
        // $applicant = tFreelancerJobApplicant::with('user','job')->find($id);
        
        $this->validate($request,[
            'description' => 'required'
        ]);

        

        $applicant = tFreelancerJobApplicant::with('user','job')
            ->where('user_id', $user_id)
            ->where('job_id', $job_id)
            ->first();

        // dd($applicant, $user_id, $job_id);
        
        $applicant->update([
            // 'job_status_id' => 3, // FREELANCER TERPILIH
            'is_awarded' => 1,
            'justi_note' => $request->description
        ]);

        // dd($applicant);
        
        $job = tFreelancerJobHeader::find($applicant->job_id);
        
        $job->update([
            'job_status_id' => 3 // FREELANCER TERPILIH
        ]);
        
        $mrp = User::where('email', 'mrp@inka.com')->first();
        
        // $email_generator = new MailFreelanceGenerator();
        $sms_helper = new SmsHelper();

        $link = 'https://freelancer.inka.co.id';

        $user = $applicant->user;
        $message = 'SELAMAT, '. $applicant->user->name . ' anda terpilih sbg Freelancer untuk: '.
            strtoupper($job->title).'.'.PHP_EOL. 
            'Silahkan cek di ' . $link . PHP_EOL.
            'Terima Kasih ';

        $subject = 'FREELANCER TERPILIH : ' . $job->title;

        $message_mrp = 'Freelancer terpilih atas nama , '. $applicant->user->name . ' pada pekerjaan : '.
            strtoupper($job->title).'.'.PHP_EOL. 
            'Silahkan cek di ' . $link . PHP_EOL.
            'Segera terbitkan kontrak, Terima Kasih ';

        if($user->no_telp){
            try{            
                // dispatch(new MailChooseFreelance($applicant->user->name, $applicant->job->title, $link, $applicant->user->email));
                $sms_helper->postSms($user, $message, $subject);
                $sms_helper->postSms($mrp, $message_mrp, $subject);
            }catch(Exception $e){
                // dd($e);    
            }
        }
        

        alert()->success(' BERHASIL MEMILIH FREELANCER ',' SUKSES')->persistent('Close');

        return redirect(route('freelance_job.index'));
    }
}
