<?php

namespace App\DataTables\freelance;

use App\User;
use Yajra\Datatables\Services\DataTable;
use App\mTtdPejabat;

class AdminPejabatTtdDataTable extends DataTable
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
            
            ->addColumn('edit', function($request){
                return view ('datatable._edit',[
                    'model'    => $request,
                    'edit_url' => route('admin_add_pejabat.edit', $request->id)
                ]);
            })

            ->addColumn('delete', function($request){ 
                return view ('datatable._delete',[
                    'model'    => $request,
                    'delete_url' => route('admin_add_pejabat.destroy', $request->id),
                    'confirm_message' => 'Apakah anda yakin akan menghapus ' . $request->nama_pejabat.' ? '
                ]); 
            })

            ->addColumn('active', function($request){
                if($request->is_active == 1){
                    return view ('datatable._actived',[
                        'model'    => $request,
                        'active_url' => route('active.mrp', $request->id),
                        'confirm_message' => 'Apakah anda yakin akan non-aktifkan ' . $request->nama_pejabat.' ? '
                    ]);
                }else{
                    return view ('datatable._actived',[
                        'model'    => $request,
                        'active_url' => route('active.mrp', $request->id),
                        'confirm_message' => 'Apakah anda yakin akan aktifkan ' . $request->nama_pejabat.' ? '
                    ]);
                }
                
            })

            ->editColumn('is_active', function($request){
                if($request->is_active == 1 ){
                    return 'Aktif';
                }else{
                    return 'Tidak Aktif';
                }
            })

        ->rawColumns(['edit','delete','active'])
        ->make('true');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Support\Collection
     */
    public function query()
    {
        $query = mTtdPejabat::select('m_ttd_pejabat.*');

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
            (['data'=> 'active' ,'name' => 'active' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'edit' ,'name' => 'edit' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'delete' ,'name' => 'delete' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'id' ,'name' => 'id' , 'title' => 'ID','visible' => false]),
            (['data'=> 'nama_pejabat' ,'name' => 'nama_pejabat' , 'title' => 'Nama Pejabat']),
            (['data'=> 'deskripsi_jabatan' ,'name' => 'deskripsi_jabatan' , 'title' => 'Deskripsi Jabatan']),
            (['data'=> 'is_active' ,'name' => 'is_active' , 'title' => 'Status'])
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'freelanceadminpejabatttd_' . time();
    }
}
