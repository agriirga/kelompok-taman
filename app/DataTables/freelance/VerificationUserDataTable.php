<?php

namespace App\DataTables\freelance;

use App\User;
use Yajra\Datatables\Services\DataTable;

class VerificationUserDataTable extends DataTable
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
            
            ->addColumn('verif', function($request){
                return view ('datatable._verif',[
                    'model'    => $request,
                    'verif_url' => route('profil.user_freelance', $request->id)
                ]);
            })

            ->addColumn('delete', function($request){ 
                return view ('datatable._delete',[
                    'model'    => $request,
                    'delete_url' => route('master_skill.destroy', $request->id),
                    'confirm_message' => 'Apakah anda yakin akan menghapus ' . $request->skill_description.' ? '
                ]); 
            })

            ->editColumn('is_verified', function($request){
                if($request->is_verified == 1 ){
                    return 'Verifikasi';
                }else{
                    return 'Belum Verifikasi';
                }
            })

        ->rawColumns(['verif','delete'])
        ->make('true');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Support\Collection
     */
    public function query()
    {
        $query = User::where('user_type_id', 2)->select('users.*');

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
            (['data'=> 'verif' ,'name' => 'verif' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            // (['data'=> 'delete' ,'name' => 'delete' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'id' ,'name' => 'id' , 'title' => 'ID','visible' => false]),
            (['data'=> 'name' ,'name' => 'name' , 'title' => 'Nama']),
            (['data'=> 'nik' ,'name' => 'nik' , 'title' => 'NIK']),
            (['data'=> 'is_verified' ,'name' => 'is_verified' , 'title' => 'Status'])
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'freelanceverificationuser_' . time();
    }
}
