<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\DaftarIrDataTable;

use Carbon\Carbon;
use App\tInfaqRutin;
use App\mBulan;
use App\tVerifikasiIr;

use Alert;

class KuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(DaftarIrDataTable $dataTable)
    {
        return $dataTable->render('infaq_rutin.ku.index');
    }

    public function show($id)
    {
        $ir = tInfaqRutin::with('user','month','detail','status')->findOrFail($id);
        $yearNow = Carbon::today()->year;
        
        // $tahun = [$yearNow-1 => $yearNow-1, $yearNow => $yearNow];
        $tahun = [$yearNow => $yearNow];
        
        $monthNow = Carbon::today()->month;

        $bulan = mBulan::whereBetween('id', [$monthNow-1, $monthNow+1]); 
        return view('infaq_rutin.ku.show')->with(compact('ir','tahun','bulan'));
    }

    /* Verifikasi IR */
    public function update(Request $request, $id)
    {

        $this->validate($request,[
            'status' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        
        $ir = tInfaqRutin::with('user','month')->findOrFail($id);

        $verifikasi = tVerifikasiIr::create([
            'ir_id' => $ir->id,
            'month' => $request->bulan,
            'year' => $request->tahun,
        ]);

        $ir->status_id = $request->status;
        $ir->save();

        Alert::success("Berhasil Melakukan Verifikasi Data IR - " . $ir->user->name . ' / ' . $ir->month->nama_bulan . ' - ' . $ir->tahun )->persistent("Close");
        return redirect()->route('ku_verifikasi.index');
    }

}
