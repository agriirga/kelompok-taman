<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\freelance\CreateJobDataTable;
use App\DataTables\freelance\JobApplicantDataTable; 

use Auth;
use Carbon\Carbon;

use App\User;
use App\mProject;
use App\mFreelanceSkill;
use App\tFreelancerJobRevNote;
use App\tFreelancerJobHeader;
use App\tFreelancerJobDetail;
use App\tFreelancerJobApplicant;
use App\tFreelancerJobSkill;
use App\Model\tAttachment;
use App\Model\mAttachmentType;

use App\Service\MailFreelanceGenerator;
use App\Jobs\MailChooseFreelance;
use App\Helper\AttachmentHelper;
use App\Helper\SmsHelper;
use App\Helper\FreelanceHelper;

use DB;
use Alert;

class CreateJobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $view = 'freelance.create_job.';

    public function draftIndex(CreateJobDataTable $dataTable){

        $fh = new FreelanceHelper();
        $fh->getFreelanceCount();

        $type = 'draft';
        return $dataTable->with('type' , $type)->render($this->view .'index',compact('type'));
    }

    public function contractIndex(CreateJobDataTable $dataTable){

        $fh = new FreelanceHelper();
        $fh->getFreelanceCount();

        $type = 'contract';
        // dd('tes');
        return $dataTable->with('type' , $type)->render($this->view .'index',compact('type'));
    }

    public function index(CreateJobDataTable $dataTable)
    {
        $fh = new FreelanceHelper();
        $fh->getFreelanceCount();
        
        if(Auth::user()->hasRole('freelance'))
            return redirect(route('user_freelance.index'));
        
        $type = 'publish';
        return $dataTable->with('type' , $type)->render($this->view .'index',compact('type'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $job = null;
        // dd($job);
        $project_code = mProject::select(DB::raw('CONCAT(project_code," - ",
            project_description) as project'), 'id as id')->get();

        return view($this->view.'user_inka.create', compact('job','project_code'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'title' => 'required',
            'duration' => 'required',
            'description' => 'required',
            'project' => 'required',
            
            'skills'=> 'required',
            'skills.*'=> 'required|exists:m_freelance_skills,id'
        ]);

      
        // $concat_tags = '';
        // foreach($request->tags as $key =>  $tags)
        //     ($key> 0) ? $concat_tags = $concat_tags . ',' . $tags : $concat_tags = $tags;

    
        
        $user = User::with('divisi')->find(Auth::id());

        $job = tFreelancerJobHeader::create([
            'title' => $request->title,
            'description' => $request->description,
            'job_code' => md5(Carbon::now()->toDateTimeString()),
            'request_date' => Carbon::now(),
            'deliv_date' => Carbon::now()->addDays($request->duration),
            'user_id' => Auth::id(),
            'project_id' => $request->project,
            'duration' => $request->duration,
            'job_status_id' => -1 ,
            'dept_code' => $user->divisi->division_code,
            // untuk memudahkan label langsung ditulis disini
            'div_code' => $user->divisi->division_name 
          
        ]);

        /* add skill  */

        foreach($request->skills as $skill){
            $project_skill = tFreelancerJobSkill::where('job_id', $job->id)->where('skill_id', $skill)->first();

            if(!$project_skill){
                $project_skill = tFreelancerJobSkill::create([
                    'job_id' => $job->id,
                    'skill_id' => $skill
                ]);
            }
        }

        /* delete old skill, jika ada update */

        $project_skill_del = tFreelancerJobSkill::where('job_id', $job->id)->whereNotIn('skill_id', $request->skills)->delete();

        $this->uploadFile($request, $job);
        
        alert()->success(' MENAMBAHKAN PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.show', $job->id));
    }


    public function StoreDtl(Request $request, $job_id){
        
        $this->validate($request,[
            'description' => 'required',
            'value' => 'required',
            'qty' => 'required'
        ]);

        $job = tFreelancerJobHeader::find($job_id);
        $job_detail = tFreelancerJobDetail::create([
            'job_id' => $job_id,
            'description' => $request->description,
            'quantity' => $request->qty,
            'value' => $request->value,
            'total_value' => $request->qty * $request->value
        ]);

        // $this->uploadFile($request, $job);

        alert()->success(' MENAMBAHKAN DETAIL PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.show', $job_id));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(JobApplicantDataTable $dataTable, $id)
    {
        // dd($id);
        $user = Auth::user();
        $job = tFreelancerJobHeader::with('job_upload')->find($id);
        
        
        // refactor code to another controller 

        if($job->job_status_id >= 4){
            if(Auth::user()->hasRole('mrp'))
                return redirect(route('mrp_kontrak.view_contract', $job->id));
            elseif(Auth::user()->hasRole('freelance'))
                // dd('stop');
                return redirect(route('freelancer.show', $job->id));            
        }
        
        
        $user = Auth::user();
        $user_apply = tFreelancerJobApplicant::where('job_id', $job->id)->where('user_id', $user->id)->first();

        $applicant = tFreelancerJobApplicant::with('job','user')->where('job_id', $job->id)->get();

        $job_detail = tFreelancerJobDetail::with('progress','review')->where('job_id', $job->id)->get();
        $job_skill = tFreelancerJobSkill::where('job_id', $job->id)->get();

        $list_skill = '';
        $is_rev = false;
        $rev_note = null;

        $rev = tFreelancerJobRevNote::where('job_id', $id)->where('is_resolved',0)->first();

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
            if(Auth::user()->hasRole('user_inka'))
                return view('freelance.review_job.user_inka.show', compact('job','user','user_apply','job_detail', 'list_skill','rev_note','job_dtl','applicant_awarded'));           
        }

        // dd($job_dtl);
        $job_deal = null;
        return $dataTable->with('job_id' , $job->id)
            ->render($this->view . '.show', compact('job','user_apply','user','applicant','job_detail', 'list_skill','rev_note','job_dtl','applicant_awarded','job_deal'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
       
        $job = tFreelancerJobHeader::find($id);
        
        $job_taglist = $job->tag_list;
        $job_taglist = explode(",", $job_taglist);
        
        foreach($job_taglist as $tag)
            $taglist[$tag] = $tag;

        $project_code = mProject::select(DB::raw('CONCAT(project_code," - ",
        project_description) as project'), 'id as id')->get();

        $project_skill = tFreelancerJobSkill::where('job_id', $id)->get()->pluck('skill_id')->toArray();
        return view($this->view.'user_inka.create', compact('job', 'taglist','job_taglist','project_code','project_skill'));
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
            'title' => 'required',
            'duration' => 'required',
            'description' => 'required',
            'project' => 'required',
            // 'tags' => 'required',
            'skills'=> 'required',
            'skills.*'=> 'required|exists:m_freelance_skills,id'
        ]);

        $job = tFreelancerJobHeader::find($id);
        
        $job->update([
            'title' => $request->title,
            'description' => $request->description,
            'job_code' => md5(Carbon::now()->toDateTimeString()),
            'request_date' => Carbon::now(),
            'deliv_date' => Carbon::now()->addDays($request->duration),
            'user_id' => Auth::id(),
            'project_id' => $request->project,
            
            'duration' => $request->duration,
            'job_status_id' => -1 ,
            // 'tag_list' => $concat_tags
        ]);

        /* add skill  */

        foreach($request->skills as $skill){
            $project_skill = tFreelancerJobSkill::where('job_id', $job->id)->where('skill_id', $skill)->first();

            if(!$project_skill){
                $project_skill = tFreelancerJobSkill::create([
                    'job_id' => $job->id,
                    'skill_id' => $skill
                ]);
            }
        }

        /* delete old skill, jika ada update */

        $project_skill_del = tFreelancerJobSkill::where('job_id', $job->id)->whereNotIn('skill_id', $request->skills)->delete();
        
        $this->uploadFile($request, $job);

        alert()->success(' MERUBAH PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.show', $job->id));

    }

    public function uploadFile($request, $job){
        $file_proposal = $request->file('lampiran_proposal');

        if(!is_null($request->file('lampiran_proposal'))){ // LAMPIRAN PROPOSAL
            
                $helper = new AttachmentHelper();
                $uploaded_type = mAttachmentType::where('document_code', 'FREELANCER_PROPOSAL')->first();
                
                $attachment = $helper->saveAttachmentFreelancer($file_proposal, $job , $uploaded_type->id);  

                if($attachment){
                    $job->update([
                        'mrp_attachment_id' => $attachment->id
                    ]);
                }
        }

        $file_deskripsi = $request->file('lampiran_pekerjaan');

        if(!is_null($request->file('lampiran_pekerjaan'))){ // LAMPIRAN PEKERJAAN
            
            $helper = new AttachmentHelper();
            $uploaded_type = mAttachmentType::where('document_code', 'FREELANCER_JOB')->first();
                
            $attachment = $helper->saveAttachmentFreelancer($file_deskripsi, $job , $uploaded_type->id);  

            if($attachment){
                $job->update([
                    'job_attachment_id' => $attachment->id
                ]);
            }
        }

        return null;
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

    public function delDtl($dtl_id){
        $del = tFreelancerJobDetail::find($dtl_id);
        $del->delete();

        alert()->error(' HAPUS DETAIL PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.show', $del->job_id));
    }

    public function releaseJob($job_id){

        // cari dulu apakah ada rev note dari MRP yang butuh diresolved

        $list_rev = tFreelancerJobRevNote::where('job_id' , $job_id)->where('is_resolved',0)->get();

        foreach($list_rev as $rev)
            $rev->update(['is_resolved' => true]);

        $job = tFreelancerJobHeader::find($job_id);

        $job->update(['job_status_id' => 1]);

        alert()->success(' RILIS DRAFT PEKERJAAN ',' SUKSES')->persistent('Close');
        return redirect(route('freelance_job.draft'));
    }



    public function koreksiMrp(Request $request, $job_id){
    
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

        $job = tFreelancerJobHeader::find($job_id);

        
        $job->update(['job_status_id' => $request->status]);

        // dd($job, $request->status);
        $rev_note = null;
        if($request->status == 0){
            $rev_note = tFreelancerJobRevNote::create([
                'job_id' => $job_id,
                'notes' => $request->description,
                'is_resolved' => 0 
            ]);
        }
        if($request->status == 0){
            alert()->success(' KOREKSI PEKERJAAN ',' SUKSES')->persistent('Close');
        }else{
            alert()->success(' TERBITKAN PEKERJAAN ',' SUKSES')->persistent('Close');
        }
        
        return redirect(route('freelance_job.index'));

    }

    public function downloadFile($id){
        $proposal = tAttachment::find($id);
        
        /* dapatkan nama file nya */
        $lokasi = $proposal->file_location;
        $nama_file = explode("/", $lokasi);
        $size = (sizeof($nama_file));
        $nama_file = $nama_file[$size-1];
        
        return redirect(route('download.freelancer',$id));
    }


    public function pilihFreelancer($id){
        $applicant = tFreelancerJobApplicant::with('user','job')->find($id);
        
        
        $applicant->update([
            // 'job_status_id' => 3, // FREELANCER TERPILIH
            'is_awarded' => 1,
            'is_accepted' => 0 
            //  0 menanti sebuah jawaban dari freelancer , wkwkwkkw
        ]);
        
        $job = tFreelancerJobHeader::find($applicant->job_id);
        
        $job->update([
            'job_status_id' => 3 // FREELANCER TERPILIH
        ]);
        
        // $email_generator = new MailFreelanceGenerator();
        $sms_helper = new SmsHelper();

        $link = 'https://freelancer.inka.co.id';

        $user = $applicant->user;
        $message = 'SELAMAT, '. $applicant->user->name . ' anda terpilih sbg Freelancer untuk: '.
            strtoupper($job->title).'.'.PHP_EOL. 
            'Silahkan cek di ' . $link . PHP_EOL.
            'Terima Kasih ';

        $subject = 'FREELANCER TERPILIH : ' . $job->title;

        if($user->no_telp){
            try{            
                // dispatch(new MailChooseFreelance($applicant->user->name, $applicant->job->title, $link, $applicant->user->email));
                $sms_helper->postSms($user, $message, $subject);
            }catch(Exception $e){
                // dd($e);    
            }
        }
        

        alert()->success(' BERHASIL MEMILIH FREELANCER ',' SUKSES')->persistent('Close');

        return redirect(route('freelance_job.index'));
    }
}
