<?php

namespace App\DataTables\freelance;

use App\User;
use Yajra\Datatables\Services\DataTable;
use App\tFreelancerJobHeader;
use Auth;

class JobPublishedKeuDataTable extends DataTable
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
                            'show_url' => route('keu.view_contract', $request->id),
                            // 'confirm_message' => 'Are you sure want to approve this meeting plan ? '
                    ]);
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
    

            ->rawColumns(['show','bapp'])
            ->make('true');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Support\Collection
     */
    public function query()
    {
        $query = tFreelancerJobHeader::where('job_status_id','>=', 1)->select('t_freelancer_job_headers.*');
     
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
            // (['data'=> 'bapp' ,'name' => 'bapp' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            // (['data'=> 'download' ,'name' => 'download' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'id' ,'name' => 'id' , 'title' => 'ID','visible' => false]),
            (['data'=> 'title' ,'name' => 'title' , 'title' => 'Judul']),
            // (['data'=> 'description' ,'name' => 'description' , 'title' => 'Deskripsi']),
            (['data'=> 'job_status_id' ,'name' => 'job_status_id' , 'title' => 'Status Pekerjaan']),
            (['data'=> 'tag_list' ,'name' => 'tags' , 'title' => 'tags']),
            // (['data'=> 'div_code' ,'name' => 'div_code' , 'title' => 'div_code']),
            // (['data'=> 'dept_code' ,'name' => 'dept_code' , 'title' => 'dept_code']),
            // (['data'=> 'user_id' ,'name' => 'user_id' , 'title' => 'user_id']),
            // (['data'=> 'banner_attachment_id' ,'name' => 'banner_attachment_id' , 'title' => 'banner_attachment_id']),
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
