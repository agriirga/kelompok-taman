<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\freelance\AdminPejabatTtdDataTable;
use App\mTtdPejabat;

class AdminPejabatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $view = 'freelance.master.jabatan.';

    public function index(AdminPejabatTtdDataTable $dataTable)
    {
        return $dataTable->render($this->view .'index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view($this->view.'create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'nama_pejabat' => 'required',
            'deskripsi_jabatan' => 'required'
        ]);

        $pejabat = new mTtdPejabat();
        $pejabat->nama_pejabat = $request->nama_pejabat;
        $pejabat->deskripsi_jabatan = $request->deskripsi_jabatan;
        $pejabat->is_active = 0;
        $pejabat->save();

        alert()->success('TAMBAH PEJABAT ',' SUKSES')->persistent('Close');
        return redirect(route('admin_add_pejabat.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pejabat = mTtdPejabat::find($id);
        
        return view($this->view.'edit')->with(compact('pejabat'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'nama_pejabat' => 'required',
            'deskripsi_jabatan' => 'required'
        ]);

        $pejabat = mTtdPejabat::find($id);
        $pejabat->nama_pejabat = $request->nama_pejabat;
        $pejabat->deskripsi_jabatan = $request->deskripsi_jabatan;
        $pejabat->save();

        alert()->success('UBAH PEJABAT ',' SUKSES')->persistent('Close');
        return redirect(route('admin_add_pejabat.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $pejabat = mTtdPejabat::find($id);
        $pejabat->delete();

        alert()->warning('HAPUS PEJABAT ',' SUKSES')->persistent('Close');
        return redirect(route('admin_add_pejabat.index'));
    }

    public function activedMrp($id)
    {
        $pejabat = mTtdPejabat::find($id);

        if($pejabat->is_active == 1){
            $pejabat->is_active = 0;
            $pejabat->save();

            alert()->success('NON-AKTIF ',' SUKSES')->persistent('Close');
        }else{
            $pejabat->is_active = 1;
            $pejabat->save();

            alert()->success('AKTIF ',' SUKSES')->persistent('Close');
        }
        
        return redirect(route('admin_add_pejabat.index'));
    }
}
