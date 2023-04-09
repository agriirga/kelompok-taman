<?php

namespace App\Helper;
use App\mUserDivisi;
use App\tFreelancerJobHeader;
use App\tFreelancerJobReview;
use App\tFreelancerJobDone;
use App\User;

use Session;
use Auth;

class FreelanceHelper
{   
    public function getFreelanceCount(){

        $user = Auth::user();

        if($user->hasRole('user_inka')){
            $divisi = mUserDivisi::where('id', $user->div_id)->first();

            $draft_jobs_inka = tFreelancerJobHeader::with('project')
                        ->where('job_status_id','<=',1)
                        ->where('dept_code', $divisi->division_code)->count();

            $publish_jobs_inka = tFreelancerJobHeader::with('project')
                        ->whereIn('job_status_id',[2,3])
                        ->where('dept_code', $divisi->division_code)->count();

            $contract_jobs_inka = tFreelancerJobHeader::with('project')
                        ->where('job_status_id',4)
                        ->where('dept_code', $divisi->division_code)->count();

            $freelance_count = array();
            $freelance_count['draft_jobs_inka'] = $draft_jobs_inka;
            $freelance_count['publish_jobs_inka'] = $publish_jobs_inka;
            $freelance_count['contract_jobs_inka'] = $contract_jobs_inka;
        }
        elseif($user->hasRole('mrp')){
            $draft_jobs_mrp = tFreelancerJobHeader::with('project')
                        ->where('job_status_id','=',1)->count();

            $publish_jobs_mrp = tFreelancerJobHeader::with('project')
                        ->whereIn('job_status_id',[2,3])->count();

            $contract_jobs_mrp = tFreelancerJobHeader::with('project')
                        ->where('job_status_id',4)->count();

            $contract_bapp_done = tFreelancerJobDone::get();
            
            $contract_bapp_not_done = tFreelancerJobReview::with('job.project','job_dtl')
                        ->whereNotIn('job_dtl_id', $contract_bapp_done->pluck('job_dtl_id'))->count();
                    //  dd($contract_bapp_done, $contract_bapp_not_done);   
            $freelance_count = array();
            $freelance_count['draft_jobs_mrp'] = $draft_jobs_mrp;
            $freelance_count['publish_jobs_mrp'] = $publish_jobs_mrp;
            $freelance_count['contract_jobs_mrp'] = $contract_jobs_mrp;
            $freelance_count['contract_bapp_done'] = $contract_bapp_done;
            $freelance_count['contract_bapp_not_done'] = $contract_bapp_not_done;
        }elseif($user->hasRole('freelance')){
            $freelance = tFreelancerJobHeader::with('project')
                        ->where('job_status_id', 2)->count();

            $freelance_count = array();
            $freelance_count['freelance'] = $freelance;
        }elseif($user->hasRole('admin_freelance')){
            $freelance = User::where('is_verified', 0)->count();

            $freelance_count = array();
            $freelance_count['freelance'] = $freelance;
        }else{ //KEU
            $contract_bapp_done = tFreelancerJobDone::count();

            $freelance_count = array();
            $freelance_count['contract_bapp_done'] = $contract_bapp_done;
        }      

        

        // dd($freelance_count);

        Session::put('freelance_count', $freelance_count);
    }

}
