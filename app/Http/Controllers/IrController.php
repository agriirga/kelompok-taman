<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\PersonalIrDataTable;

use Carbon\Carbon;
use App\tInfaqRutin;
use App\tIrDetail;

use Auth;
use Alert;


class IrController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PersonalIrDataTable $dataTable)
    {
        return $dataTable->render('infaq_rutin.index');
        // return view('infaq_rutin.index2');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $yearNow = Carbon::today()->year;

        $tahun = [$yearNow-1 => $yearNow-1, $yearNow => $yearNow];

        // $bulan = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 
        //     'Agustus', 'September', 'Oktober', 'November', 'December');

        
        return view('infaq_rutin.create')->with(compact('tahun'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request);
        
        $this->validate($request,[
            'bulan' => 'required',
            'tahun' => 'required',
            'ir' => 'required',
            'seperempat_ir' => 'required',
            'jimpitan' => 'required',
            'siar2_sdit' => 'required',
            'beras_pondok' => 'required',
            'sodaqoh_daerah_desa_kelompok' => 'required',
            'dhuafa' => 'required',
            'infaq_daerah' => 'required',
            'infaq_desa' => 'required',
            'infaq_kelompok' => 'required',           
        ]);

        $ir_header = tInfaqRutin::create([
            'user_id' => Auth::id(),
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'status_id' => 0
        ]);

        // IR
        $ir_detail_ir = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'IR',
            'jumlah' => $request->ir
        ]);

        // 1/4 IR
        $ir_detail_14 = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => '1/4 IR',
            'jumlah' => $request->seperempat_ir
        ]);

        // SDIT
        $ir_detail_sdit = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'SIAR-SIAR SDIT',
            'jumlah' => $request->siar2_sdit
        ]);

        // Jimpitan
        $ir_detail_jimpitan = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'JIMPITAN',
            'jumlah' => $request->jimpitan
        ]);

        // Beras Pondok
        $ir_detail_beras_pondok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'BERAS PONDOK',
            'jumlah' => $request->beras_pondok
        ]);

        // SODAQOH DAERAH DESA KELOMPOK
        $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'SODAQOH DAERAH DESA KELOMPOK',
            'jumlah' => $request->sodaqoh_daerah_desa_kelompok
        ]);

        // DHUAFA
        $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'DHUAFA',
            'jumlah' => $request->dhuafa
        ]);

        // INFAQ DAERAH
        $ir_detail_infaq_daerah = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'INFAQ DAERAH',
            'jumlah' => $request->infaq_daerah
        ]);

        // INFAQ DESA
        $ir_detail_infaq_desa = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'INFAQ DESA',
            'jumlah' => $request->infaq_desa
        ]);

        // INFAQ KELOMPOK
        $ir_detail_infaq_desa = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => ' INFAQ KELOMPOK',
            'jumlah' => $request->infaq_kelompok
        ]);
        
        $sum = tIrDetail::where('ir_id', $ir_header->id)->sum('jumlah');
        
        $ir_header->update([
            'jumlah_total' => $sum
        ]);


        Alert::success("Berhasil Menambahkan Data IR, Verfifikasi Pembayaran oleh KU")->persistent("Close");
        return redirect()->route('infaq_rutin.index');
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
