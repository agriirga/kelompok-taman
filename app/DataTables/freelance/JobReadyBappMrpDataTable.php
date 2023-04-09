<?php

namespace App\DataTables\freelance;

use App\User;
use Yajra\Datatables\Services\DataTable;
use App\tFreelancerJobHeader;
use App\tFreelancerJobReview;

use App\tFreelancerJobProgress;
use App\tFreelancerJobDone;
use App\tFreelancerJobDeal;
use Auth;

class JobReadyBappMrpDataTable extends DataTable
{
     /**
     * Build DataTable class.
     *
     * @return \Yajra\Datatables\Engines\BaseEngine
     */
    public function ajax()
    {
        return $this->datatables
            ->eloquent($this->query())
            ->addColumn('show', function($request){ 
                    
                return view ('datatable._show',[
                            'model'    => $request,
                            'show_url' => route('freelance_job.show', $request->id),
                            // 'confirm_message' => 'Are you sure want to approve this meeting plan ? '
                    ]);
            })

            ->addColumn('project',function($request){
                if(Auth::user()->hasRole('keu') || Auth::user()->hasRole('mrp'))
                {
                    if($request->job->project){
                        return $request->job->project->project_code . '/' . $request->job->project->project_description;
                    }else{
                        return null;
                    }
                }else{
                    return null;
                }
            })  

            ->addColumn('bapp', function($request){   
                      
                $bapp_published = tFreelancerJobDone::where('job_review_id', $request->id)->first();

                if(Auth::user()->hasRole('mrp')){
                   
                    if($bapp_published)
                    {
                            return view ('datatable._show',[
                                'model'    => $bapp_published,
                                'show_url' => route('mrp.show_bapp', $bapp_published->id),
                                // 'confirm_message' => 'Are you sure want to approve this meeting plan ? '
                        ]);
                    }
                    else{
                        return view ('datatable._send',[
                                    'model'    => $request,
                                    'active_url' => route('mrp.create_bapp', $request->id),
                            ]);
                    }
                }else{
                   
                    if($bapp_published)
                    {
                            return view ('datatable._show',[
                                'model'    => $bapp_published,
                                'show_url' => route('mrp.show_bapp', $bapp_published->id),
                                // 'confirm_message' => 'Are you sure want to approve this meeting plan ? '
                        ]);
                    }else{
                        return null;
                    }
                }
               
            })

            ->addColumn('status_bapp', function($request){   
               

                $bapp_published = tFreelancerJobDone::where('job_review_id', $request->id)->first();

                if($bapp_published)
                    return $bapp_published->bapp_number;
                else
                    return '-';
            })

            ->editColumn('job_status_id', function($request){
                if($request->job_status_id <= 0 ){
                    return 'Drafted';
                }elseif($request->job_status_id == 1){
                    return 'Release User';
                }elseif($request->job_status_id == 2){
                    return 'Publish';
                }elseif($request->job_status_id == 3){
                    return 'Freelancer Terpilih';
                }elseif($request->job_status_id == 4){
                    return 'Kontrak';
                }elseif($request->job_status_id == 5){
                    return 'Review User';
                }elseif($request->job_status_id == 6){
                    return 'BAPP';
                }
            })
    

            ->rawColumns(['show','bapp','status_bapp','project'])
            ->make('true');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Support\Collection
     */
    public function query()
    {
        $user = Auth::user();
        $review_ok = tFreelancerJobProgress::where('status',1)->get();

        if($user->hasRole('mrp')){
           $type = $this->type;
            
            if($type == 'contract'){
                $query = tFreelancerJobReview::with('job.project','job_dtl')
                    ->whereIn('job_dtl_id', $review_ok->pluck('job_dtl_id'))
                    ->orderBy('created_at', 'DESC')->select('t_freelancer_job_reviews.*');
            }
                
        }elseif($user->hasRole('freelance'))
        {
            $awarded = tFreelancerJobDeal::select('job_id')->where('freelancer_id', $user->id)->get();
            $query = tFreelancerJobReview::with('job.project','job_dtl')->whereIn('job_id',$awarded->pluck('job_id'))
                ->whereIn('job_dtl_id', $review_ok->pluck('job_dtl_id'))    
                ->orderBy('created_at', 'DESC')->select('t_freelancer_job_reviews.*');
        }elseif($user->hasRole('keu')){
           
                $query = tFreelancerJobReview::with('job.project','job_dtl')
                    // ->whereIn('job_dtl_id', $review_ok->pluck('job_dtl_id'))
                    
                    ->orderBy('created_at', 'DESC')->select('t_freelancer_job_reviews.*');
               
        }
        else{
            $query = tFreelancerJobReview::with('job.project','job_dtl')
                ->where('job_dtl_id', $review_ok->pluck('job_dtl_id'))    
                ->orderBy('created_at', 'DESC')->select('t_freelancer_job_reviews.*');
        }
        

        return $this->applyScopes($query);
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\Datatables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
        ->columns($this->getColumns())

        ->parameters([
            'buttons' => [],
            'dom' => '<"row"<"col-sm-4"l><"col-sm-5"B><"col-sm-3"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-5"i><"col-sm-7"p>>',  
        ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            (['data'=> 'bapp' ,'name' => 'bapp' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'id' ,'name' => 'id' , 'title' => 'ID','visible' => false]),
            (['data'=> 'status_bapp' ,'name' => 'status_bapp' , 'title' => 'Nomor BAPP','searchable' => false,]),
            (['data'=> 'job.job_code' ,'name' => 'job.job_code' , 'title' => 'Nomor Kontrak','searchable' => false,]),
            (['data'=> 'job.title' ,'name' => 'job.title' , 'title' => 'Judul Pekerjaan']),
            (['data'=> 'job.div_code' ,'name' => 'job.div_code' , 'title' => 'Pemberi Kerja']),
            (['data'=> 'project' ,'name' => 'project' , 'title' => 'Proyek']),
           
            (['data'=> 'job_dtl.description' ,'name' => 'job_dtl.description' , 'title' => 'Item Pekerjaan']),
            (['data'=> 'job_dtl.quantity' ,'name' => 'job_dtl.quantity' , 'title' => 'Qty','searchable' => false,]),
            (['data'=> 'qty_ok' ,'name' => 'qty_ok' , 'title' => 'Qty OK','searchable' => false,]),
            
           ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'freelancecreatejob_' . time();
    }
}
