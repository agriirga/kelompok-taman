<?php

namespace App\DataTables;

use App\User;
use Yajra\Datatables\Services\DataTable;

class UserDataTable extends DataTable
{
    public function ajax()
    {
        return $this->datatables
            ->eloquent($this->query())
            
            // ->addColumn('verifikasi', function($request){
                

            //     if($request->status_id == 0){
            //         return view ('datatable._edit',[
            //             'model'    => $request,
            //             'edit_url' => route('ku_verifikasi.show', $request->id)
            //         ]);
            //     }else{
            //         return null;
            //     }

            // })

            ->addColumn('edit', function($request){ 
                       
                return view ('datatable._edit',[
                            'model'    => $request,
                            'edit_url' => route('sa.akun.reset', $request->id),
                    ]);
            })

            // ->editColumn('jumlah_total', function($request){
                
            //     $total = number_format( $request->jumlah_total , 0 , '.' , ',' ); 
            //     return $total;
            // })

            /*->addColumn('periode',function($request){
                return $request->month->nama_bulan .  ' - '. $request->tahun;
            })*/
            

            // ->addColumn('delete', function($request){ 
                 
                
            //     if($request->status_id == 0){
            //         return view ('datatable._delete',[
            //             'model'    => $request,
            //             'delete_url' => route('infaq_rutin.destroy', $request->id),
            //             'confirm_message' => 'Apakah anda yakin akan menghapus ' . $request->bulan. ' - ' .$request->tahun . ' ? '
            //         ]);     
            //     }else{
            //         return null;
            //     }

            // })

        ->rawColumns(['verifikasi','edit','show'])
        ->make('true');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Support\Collection
     */
    public function query()
    {
        $query = User::whereNotNull('username')
            // ->where('user_id',Auth::id())
            ->select('users.*');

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
            // (['data'=> 'verifikasi' ,'name' => 'verifikasi' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            (['data'=> 'edit' ,'name' => 'edit' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            // (['data'=> 'name' ,'name' => 'month.nama_bulan' , 'title' => 'Bulan','searchable' => false,]),            
            (['data'=> 'name' ,'name' => 'name' , 'title' => 'Nama']),
            (['data'=> 'username' ,'name' => 'username' , 'title' => 'Kode Pengguna']),            
            // (['data'=> 'jumlah_total' ,'name' => 'jumlah_total' , 'title' => 'Jumlah (Rupiah)','searchable' => false]),
            // (['data'=> 'status.nama_status' ,'name' => 'status.nama_status' , 'title' => 'Status']),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'ir_saya' . time();
    }
}
