<?php

namespace App\DataTables\freelance;

use App\User;
use Yajra\Datatables\Services\DataTable;

use App\tFreelancerJobHeader;
use App\tFreelancerJobReview;
use App\tFreelancerJobDone;
use App\tFreelancerJobDeal;
use Auth;


class JobPaymentKeuDataTable extends DataTable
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
                    ]);
            })
            
            ->addColumn('project',function($request){
                // job_review.job_dtl.job.project
                if(Auth::user()->hasRole('keu') )
                {
                    if($request->job_review->job_dtl->job->project){
                        return $request->job_review->job_dtl->job->project->project_code . '/' . $request->job_review->job_dtl->job->project->project_description;
                    }else{
                        return null;
                    }
                }else{
                    return null;
                }
            })  

            
            ->addColumn('bapp', function($request){   
                // job_review.job_dtl.job.project  
                
                if($request->bapp_number)
                {
                        return view ('datatable._show',[
                            'model'    => $request,
                            'show_url' => route('mrp.show_bapp', $request->id),
                            // 'confirm_message' => 'Are you sure want to approve this meeting plan ? '
                    ]);
                }else{
                    return null;
                }
              
            })

            
            ->addColumn('status_bapp', function($request){   
               
                if($request->bapp_number)
                    return $request->bapp_number;
                else
                    return '-';
            })

            
            ->addColumn('payment', function($request){   
                      
                if($request->payment_attachment_id)
                {
                    return null;    
                }
                else{    
                    return view ('datatable._payment',[
                        'model'    => $request,
                        'payment_url' => route('keu.view_job_done', $request->id),
                    ]);
                }
               
            })

            /*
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
            })*/
    
            ->rawColumns(['show','bapp','status_bapp','project','payment'])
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

        if($user->hasRole('keu')){
           
            
            // $query = tFreelancerJobReview::with('job.project','job_dtl')
            //         ->orderBy('created_at', 'DESC')->select('t_freelancer_job_reviews.*');
               
            $query = tFreelancerJobDone::with('job_review.job_dtl.job.project','job')->select('t_freelancer_job_dones.*');
        }
        else{
            /*$query = tFreelancerJobReview::with('job.project','job_dtl')
                ->orderBy('created_at', 'DESC')->select('t_freelancer_job_reviews.*');
            */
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
            
            // dikomen dulu, karena methodnya belum jadi 
            
            // (['data'=> 'payment' ,'name' => 'payment' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            
            (['data'=> 'id' ,'name' => 'id' , 'title' => 'ID','visible' => false]),
            (['data'=> 'status_bapp' ,'name' => 'status_bapp' , 'title' => 'Nomor BAPP']),
            (['data'=> 'job.job_code' ,'name' => 'job.job_code' , 'title' => 'Nomor Kontrak']),
            (['data'=> 'job_review.job_dtl.job.title' ,'name' => 'job_review.job_dtl.job.title' , 'title' => 'Judul Pekerjaan']),
            (['data'=> 'job_review.job_dtl.job.div_code' ,'name' => 'job_review.job_dtl.job.div_code' , 'title' => 'Pemberi Kerja']),
            (['data'=> 'project' ,'name' => 'project' , 'title' => 'Proyek','searchable' => false,]),
           
            (['data'=> 'job_review.job_dtl.description' ,'name' => 'job_review.job_dtl.description' , 'title' => 'Item Pekerjaan']),
            // (['data'=> 'job_dtl.quantity' ,'name' => 'job_dtl.quantity' , 'title' => 'Qty']),
            // (['data'=> 'qty_ok' ,'name' => 'qty_ok' , 'title' => 'Qty OK']),
            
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
