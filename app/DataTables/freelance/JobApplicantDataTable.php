<?php

namespace App\DataTables\freelance;

use App\User;
use Yajra\Datatables\Services\DataTable;
use App\tFreelancerJobDetail;
use App\tFreelancerJobApplicant;
use Auth;
use App\tFreelancerJobHeader;

class JobApplicantDataTable extends DataTable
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
                            'show_url' => route('user_freelance.view_freelancer_for_job', [$request->user_id,$this->job_id]),
                            // 'confirm_message' => 'Are you sure want to approve this meeting plan ? '
                    ]);
            })
            
            /*->addColumn('pilih_freelancer', function($request){ 
                $job_id = $this->job_id;
                $job = tFreelancerJobHeader::find($job_id);            
                if($job->job_status_id == 2){
                    return view ('datatable._pilih_freelancer',[
                        'model'    => $request,
                        'confirm_message' => 'Apakah anda yakin akan memilih freelancer ini ? ',
                        'pilih_url' => route('freelance_job.pilih_freelancer', $request->id),
                    ]);
                }else
                    return null;
            })*/

            ->addColumn('status_awarded', function($request){ 
            
                if($request->is_awarded)
                    return 'TERPILIH';
                else
                    return '-';
            })
            

            ->rawColumns(['pilih_freelancer','status_awarded','show'])
            ->make('true');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Support\Collection
     */
    public function query()
    {
        $job_id = $this->job_id;
        
        $query = tFreelancerJobApplicant::with('user')->where('job_id', $job_id)->select('t_freelancer_job_applicants.*');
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
            // 'dom' => '<"row"<"col-sm-5"i><"col-sm-7"p>>',  
        ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        // if(Auth::user()->hasRole('user_inka')){
            return [
                
               (['data'=> 'id' ,'name' => 'id' , 'title' => 'ID','visible' => false]),
            //    (['data'=> 'pilih_freelancer' ,'name' => 'pilih_freelancer' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
               (['data'=> 'show' ,'name' => 'show' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            
                (['data'=> 'user.name' ,'name' => 'user.name' , 'title' => 'Nama']),
                (['data'=> 'user.email' ,'name' => 'user.email' , 'title' => 'Email']),
                (['data'=> 'status_awarded' ,'name' => 'status_awarded' , 'title' => 'Status']),
                // (['data'=> 'job_status_id' ,'name' => 'job_status_id' , 'title' => 'job_status_id']),
                // (['data'=> 'tag_list' ,'name' => 'tags' , 'title' => 'tags']),
                // (['data'=> 'div_code' ,'name' => 'div_code' , 'title' => 'div_code']),
                // (['data'=> 'dept_code' ,'name' => 'dept_code' , 'title' => 'dept_code']),
                // (['data'=> 'user_id' ,'name' => 'user_id' , 'title' => 'user_id']),
                // (['data'=> 'banner_attachment_id' ,'name' => 'banner_attachment_id' , 'title' => 'banner_attachment_id']),
            ];
        // }else{
        //     return [
        //         (['data'=> 'description' ,'name' => 'description' , 'title' => 'Deskripsi']),
        //         (['data'=> 'total_value' ,'name' => 'total_value' , 'title' => 'Nilai'])
        //     ];
        // }
        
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
