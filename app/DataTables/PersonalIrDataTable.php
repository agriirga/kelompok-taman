<?php

namespace App\DataTables;

use App\User;
use Yajra\Datatables\Services\DataTable;
use App\tInfaqRutin;
use Auth;

class PersonalIrDataTable extends DataTable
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
                

                if($request->status_id == 0){
                    return view ('datatable._edit',[
                        'model'    => $request,
                        'edit_url' => route('infaq_rutin.edit', $request->id)
                    ]);
                }else{
                    return null;
                }

            })

            ->editColumn('jumlah_total', function($request){
                
                $total = number_format( $request->jumlah_total , 0 , '.' , ',' ); 
                return $total;
            })

            ->addColumn('periode',function($request){
                return $request->month->nama_bulan .  ' - '. $request->tahun;
            })
            

            ->addColumn('delete', function($request){ 
                 
                
                if($request->status_id == 0){
                    return view ('datatable._delete',[
                        'model'    => $request,
                        'delete_url' => route('infaq_rutin.destroy', $request->id),
                        'confirm_message' => 'Apakah anda yakin akan menghapus ' . $request->bulan. ' - ' .$request->tahun . ' ? '
                    ]);     
                }else{
                    return null;
                }

            })

        ->rawColumns(['edit','delete','periode'])
        ->make('true');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Support\Collection
     */
    public function query()
    {
        $query = tInfaqRutin::with('month','status')
            ->where('user_id',Auth::id())->select('t_infaq_rutin.*');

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
            'dom' => '<"row"<"col-sm-5"B>><"row"<"col-sm-12"tr>><"row"<"col-sm-5"i><"col-sm-7"p>>',  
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
            // (['data'=> 'edit' ,'name' => 'edit' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            // (['data'=> 'delete' ,'name' => 'delete' , 'title' => '' ,'orderable' => false,'searchable' => false, 'exportable' => false, 'printable'  => false, 'width' => '25px']),
            // (['data'=> 'bulan.nama_bulan' ,'name' => 'bulan.nama_bulan' , 'title' => 'Bulan']),
            // (['data'=> 'tahun' ,'name' => 'tahun' , 'title' => 'Tahun']),
            (['data'=> 'periode' ,'name' => 'periode' , 'title' => 'Periode']),            
            (['data'=> 'jumlah_total' ,'name' => 'jumlah_total' , 'title' => 'Jumlah (Rupiah)']),
            (['data'=> 'status.nama_status' ,'name' => 'status.nama_status' , 'title' => 'Status']),
            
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
