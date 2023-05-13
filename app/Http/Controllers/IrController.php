<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\PersonalIrDataTable;

use Carbon\Carbon;
use App\tInfaqRutin;
use App\tIrDetail;
use App\tVerifikasiIr;
use App\JatahJamaahTaman;
use App\mBulan;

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
    }

    public function index_mobile(){
        $data = tInfaqRutin::with('month','status')
            ->where('user_id',Auth::id())
            // ->where('tahun',2023)
            ->take(12)
            ->get();
    
       return view('infaq_rutin.index_mobile')->with(compact('data'));
    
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
        $jatah = JatahJamaahTaman::where('user_id', Auth()->user()->email)->first();
        
        return view('infaq_rutin.create')->with(compact('tahun','jatah'));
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
            'bulan' => 'required',
            'tahun' => 'required',
            'ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            
            'seperempat_ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'jimpitan' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'siar2_sdit' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'ppg' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'bata_merah' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'anak_yatim' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'beras_pondok' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'sodaqoh_daerah_desa_kelompok' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'dhuafa' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'infaq_daerah' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'infaq_desa' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            'infaq_kelompok' => 'required|regex:^[1-9][0-9]+^|not_in:0', 
            'jatah_daerah' => 'required|regex:^[1-9][0-9]+^|not_in:0',     
            'dpp_ldii_jatim' => 'required|regex:^[1-9][0-9]+^|not_in:0',     
            'jatah_daerah' => 'required|regex:^[1-9][0-9]+^|not_in:0',     
            'sepeda_motor' => 'required|regex:^[1-9][0-9]+^|not_in:0',     
            // 'thr' => 'required|regex:^[1-9][0-9]+^|not_in:0',     
            'jatah_dapur' => 'required|regex:^[1-9][0-9]+^|not_in:0',     
            // 'nuansa' => 'required|regex:^[1-9][0-9]+^|not_in:0',     
            'jatah_desa' => 'required|regex:^[1-9][0-9]+^|not_in:0',     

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

        // PPG
        $ir_detail_ppg = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'PPG',
            'jumlah' => $request->ppg
        ]);

        // BATA MERAH
        $ir_detail_bata_merah = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'BATA MERAH',
            'jumlah' => $request->bata_merah
        ]);

        // ANAK YATIM
        $ir_detail_anak_yatim = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'ANAK YATIM',
            'jumlah' => $request->anak_yatim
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

        // JATAH DAERAH
        $ir_detail_jatah_daerah = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'JATAH DAERAH',
            'jumlah' => $request->jatah_daerah
        ]);

        // DPP LDII JATIM 
        $ir_detail_dpp_ldii_jatim = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'DPP LDII JATIM',
            'jumlah' => $request->dpp_ldii_jatim
        ]);

        // SEPEDA MOTOR
        $ir_detail_sepeda_motor = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'SEPEDA MOTOR',
            'jumlah' => $request->sepeda_motor
        ]);

        // // THR
        // $ir_detail_thr = tIrDetail::create([
        //     'ir_id' => $ir_header->id,
        //     'nama_komponen' => 'THR',
        //     'jumlah' => $request->thr
        // ]);

        // JATAH DAPUR
        $ir_detail_jatah_dapur = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'JATAH DAPUR',
            'jumlah' => $request->jatah_dapur
        ]);

        // // NUANSA
        // $ir_detail_nuansa = tIrDetail::create([
        //     'ir_id' => $ir_header->id,
        //     'nama_komponen' => 'NUANSA',
        //     'jumlah' => $request->nuansa
        // ]);
        
        // JATAH DESA
        $ir_detail_jatah_desa = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'JATAH DESA',
            'jumlah' => $request->jatah_desa
        ]);

        $sum = tIrDetail::where('ir_id', $ir_header->id)->sum('jumlah');
        
        $ir_header->update([
            'jumlah_total' => $sum
        ]);

         // Store a success message in the session
        session()->flash('success', 'Form submitted successfully');

        Alert::success("Berhasil Menambahkan Data IR, Verifikasi Pembayaran oleh KU")->persistent("Close");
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
        $ir = tInfaqRutin::with('user','month','detail','status')->findOrFail($id);

        $yearNow = Carbon::today()->year;
        
        $tahun = [$yearNow-1 => $yearNow-1, $yearNow => $yearNow];
        $monthNow = Carbon::today()->month;

        $bulan = mBulan::whereBetween('id', [$monthNow-1, $monthNow+1]); 
        return view('infaq_rutin.show')->with(compact('ir','tahun','bulan'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        dd('EDIT ' . $id);
    }

    public function editDelete($id)
    {
        $ir_header = tInfaqRutin::destroy($id);
        // $ir_detail = tIrDetail::where('ir_id', $id)->get()->delete();

        Alert::success("Berhasil Menghapus Draft IR")->persistent("Close");
        return redirect()->back();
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
        dd('DELETES' . $id);
    }
}
