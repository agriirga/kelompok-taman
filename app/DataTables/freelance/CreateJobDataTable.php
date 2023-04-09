<?php

namespace App\DataTables\freelance;

use App\User;
use Yajra\Datatables\Services\DataTable;
use App\tFreelancerJobHeader;
use Auth;

class CreateJobDataTable extends DataTable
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
            // ->addColumn('action', 'freelance/createjob.action')
            ->addColumn('show', function($request){ 
                       
                return view ('datatable._show',[
                            'model'    => $request,
                            'show_url' => route('freelance_job.show', $request->id),
                            // 'confirm_message' => 'Are you sure want to approve this meeting plan ? '
                    ]);
            })

            ->addColumn('project',function($request){
                $user = Auth::user();
                if($user->hasRole('user_inka') || Auth::user()->hasRole('mrp') )
                {
                    if($request->project){
                        return $request->project->project_code . '/' . $request->project->project_description;
                    }else{
                        return null;
                    }
                }else{
                    return null;
                }
            })  

            ->addColumn('bapp', function($request){   
                return view ('datatable._send',[
                            'model'    => $request,
                            'active_url' => route('mrp.create_bapp', $request->id),
                    ]);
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

            ->editColumn('job_code', function ($request){
                if($request->job_status_id>3)
                    return $request->job_code;
                else
                    return '-';
            })
    

            ->rawColumns(['show','bapp','project','nomor_kontrak'])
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

        if($user->hasRole('user_inka')){
            $type = $this->type;
            $user_divisi = $user->divisi->division_code;
            
            
            if($type == 'draft'){
                $query = tFreelancerJobHeader::with('project')->where('job_status_id','<=',1)
                    ->where('dept_code',$user_divisi)->orderBy('created_at', 'DESC')->select('t_freelancer_job_headers.*');
            }elseif($type == 'publish'){
                $query = tFreelancerJobHeader::with('project')->whereIn('job_status_id',[2,3])
                ->where('dept_code',$user_divisi)->orderBy('created_at', 'DESC')->select('t_freelancer_job_headers.*');
            }elseif($type == 'contract'){
                    $query = tFreelancerJobHeader::with('project')->where('job_status_id',4)
                    ->where('dept_code',$user_divisi)->orderBy('created_at', 'DESC')->select('t_freelancer_job_headers.*');
            }
            
        }elseif($user->hasRole('mrp')){
            // $query = tFreelancerJobHeader::where('job_status_id', '>=',1)->select('t_freelancer_job_headers.*');
            $type = $this->type;
            
            if($type == 'draft')
                $query = tFreelancerJobHeader::with('project')->where('job_status_id','=',1)
                    ->orderBy('created_at', 'DESC')->select('t_freelancer_job_headers.*');
            elseif($type == 'publish')
                $query = tFreelancerJobHeader::with('project')->whereIn('job_status_id',[2,3])
                    ->orderBy('created_at', 'DESC')->select('t_freelancer_job_headers.*');
            elseif($type == 'contract')
                $query = tFreelancerJobHeader::with('project')->where('job_status_id',4)
                    ->orderBy('created_at', 'DESC')->select('t_freelancer_job_headers.*');
            
        }else{
            $query = tFreelancerJobHeader::with('project')->where('job_status_id', 2)
                ->orderBy('created_at', 'DESC')->select('t_freelancer_job_headers.*');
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
            (['data'=> 'show' ,'name' => 'show' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'id' ,'name' => 'id' , 'title' => 'ID','visible' => false]),
            (['data'=> 'title' ,'name' => 'title' , 'title' => 'Judul']),
            // (['data'=> 'description' ,'name' => 'description' , 'title' => 'Deskripsi']),
            (['data'=> 'job_status_id' ,'name' => 'job_status_id' , 'title' => 'Status Pekerjaan']), 
            (['data'=> 'div_code' ,'name' => 'div_code' , 'title' => 'Pemberi Kerja']),
            (['data'=> 'project' ,'name' => 'project' , 'title' => 'Proyek']),
            (['data'=> 'job_code' ,'name' => 'job_code' , 'title' => 'Nomor Kontrak']),
            
            // (['data'=> 'request_date' ,'name' => 'request_date' , 'title' => 'Tanggal Permintaan']),
        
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
