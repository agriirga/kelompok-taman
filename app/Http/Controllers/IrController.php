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
        if(Auth::user()->hasRole('KU'))
            return redirect(route('ku_verifikasi.index'));
        else
            return redirect(route('infaq_rutin.index_mobile'));

        return $dataTable->render('infaq_rutin.index');
    }

    public function index_mobile(){
        $data = tInfaqRutin::with('month','status')
            ->where('user_id',Auth::id())
            // ->where('tahun',2023)
            ->take(12)
            ->orderBy('created_at','desc')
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
        //$tahun = [$yearNow => $yearNow];
        
        $jatah = JatahJamaahTaman::where('user_id', Auth()->id())->first();
        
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
            // 'ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',  
            // 'seperempat_ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            // // 'jimpitan' => 'nullable|regex:^[1-9][0-9]+^|not_in:0',
            // 'siar2_sdit' => 'nullable|regex:^[1-9][0-9]+^|not_in:0',
            
            'ir'=> 'required|numeric|min:100',
            'seperempat_ir'=> 'required|numeric|min:100',
            'jimpitan'=> 'sometimes|nullable|numeric|min:100',
            'siar2_sdit'=> 'sometimes|nullable|numeric|min:100',

            'organisasi' => 'required|numeric|min:100',
            'dhuafa' => 'required|numeric|min:100',
            'pembinaan_generus' => 'required|numeric|min:100',
            'bata_merah' => 'required|numeric|min:100',
            'beras_pondok' => 'required|numeric|min:100',
            'sodaqoh_kegiatan' => 'required|numeric|min:100',
            'ckm' => 'required|numeric|min:100',
            'peramutan_masjid' => 'required|numeric|min:100',
            
            'infaq_daerah' => 'sometimes|nullable|numeric|min:100',
            'infaq_desa' => 'sometimes|nullable|numeric|min:100',
            //'jariyah_daerah' => 'sometimes|nullable|numeric|min:100',     
            //'jariyah_desa' => 'sometimes|nullable|numeric|min:100',     
            //'jariyah_kelompok' => 'sometimes|nullable|numeric|min:100',     
        ]);

        /*if($request->infaq_daerah){
            $this->validate($request,['infaq_daerah' => 'sometimes|nullable|numeric|min:100']);
        }
        if($request->infaq_desa){
            $this->validate($request,['infaq_desa' => 'sometimes|nullable|numeric|min:100']);
        }*/
        if($request->jariyah_daerah){
            $this->validate($request,['jariyah_daerah' => 'sometimes|nullable|numeric|min:100']);
        }
        if($request->jariyah_desa){
            $this->validate($request,['jariyah_desa' => 'sometimes|nullable|numeric|min:100']);
        }
        if($request->jariyah_kelompok){
            $this->validate($request,['jariyah_kelompok' => 'sometimes|nullable|numeric|min:100']);
        }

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

        // ORGANISASI
        $ir_detail_oragnisasi = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'ORGANISASI',
            'jumlah' => $request->organisasi
        ]);

        
        // DHUAFA
        $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'DHUAFA',
            'jumlah' => $request->dhuafa
        ]);

        // Pembinaan Generus
        $ir_detail_ppg = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'Pembinaan Generus',
            'jumlah' => $request->pembinaan_generus
        ]);

        // Beras Pondok
        $ir_detail_beras_pondok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'BERAS PONDOK',
            'jumlah' => $request->beras_pondok
        ]);

        // BATA MERAH
        $ir_detail_bata_merah = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'BATA MERAH',
            'jumlah' => $request->bata_merah
        ]);

        
        // SODAQOH KEGIATAN
        $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'SODAQOH KEGIATAN',
            'jumlah' => $request->sodaqoh_kegiatan
        ]);

        // PERAMUTAN MASJID
        $ir_detail_peramutan_masjid = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'PERAMUTAN MASJID',
            'jumlah' => $request->peramutan_masjid
        ]);

    
        // JATAH CKM
        $ir_detail_ckm = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'CKM',
            'jumlah' => $request->ckm
        ]);

    
        // INFAQ DAERAH
        if($request->infaq_daerah){
            $ir_detail_infaq_daerah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'INFAQ DAERAH',
                'jumlah' => $request->infaq_daerah
            ]);
        }
       

        // INFAQ DESA
        if($request->infaq_desa){
            $ir_detail_infaq_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'INFAQ KELOMPOK',
                'jumlah' => $request->infaq_desa
            ]);
        }
        

        // JARIYAH DAERAH
        if($request->jariyah_daerah){
            $ir_detail_jariyah_daerah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DAERAH',
                'jumlah' => $request->jariyah_daerah
            ]);
        }else{
            $ir_detail_jariyah_daerah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DAERAH',
                'jumlah' => 0
            ]);
        }

        // JARIYAH DESA
        if($request->jariyah_desa){
            $ir_detail_jariyah_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DESA',
                'jumlah' => $request->jariyah_desa
            ]);
        }else{
            $ir_detail_jariyah_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DESA',
                'jumlah' => 0
            ]);
        }

        // JARIYAH KELOMPOK
        if($request->jariyah_kelompok){
            $ir_detail_jariyah_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH KELOMPOK',
                'jumlah' => $request->jariyah_kelompok
            ]);
        }else{
            $ir_detail_jariyah_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH KELOMPOK',
                'jumlah' => 0
            ]);
        }
        

        $sum = tIrDetail::where('ir_id', $ir_header->id)->sum('jumlah');
        
        $ir_header->update([
            'jumlah_total' => $sum
        ]);

         // Store a success message in the session
        session()->flash('success', 'Form submitted successfully');

        Alert::success("Berhasil Menambahkan Data IR, Verifikasi Pembayaran oleh KU")->persistent("Close");
        return redirect()->route('infaq_rutin.index_mobile');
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
        
        if(!Auth::user()->hasRole('KU'))
        {
            if($ir->user_id != Auth::id())
                abort(403);
        }
        
        $yearNow = Carbon::today()->year;
        
        $tahun = [$yearNow => $yearNow];
        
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
        // dd('EDIT ' . $id);
        $ir = tInfaqRutin::with('user','month','detail','status')->findOrFail($id);
        
        if($ir->user_id != Auth::id())
            abort(403);



        $yearNow = Carbon::today()->year;
        $tahun = [$yearNow-1 => $yearNow-1, $yearNow => $yearNow];
        $jatah = JatahJamaahTaman::where('user_id', Auth()->id())->first();

        $ir_detail = $this->transformIrData($ir);
        
        

        return view('infaq_rutin.edit')->with(compact('ir','tahun','jatah','ir_detail'));
    }

    public function transformIrData($ir){
        $ir_detail = collect();

        foreach($ir->detail as $detail){
            $ir_detail->prepend(strval(number_format($detail->jumlah,0,'.',',')),$detail->nama_komponen);
        }

        return $ir_detail;
    }
    public function editDelete($id)
    {
        $ir = tInfaqRutin::findOrFail($id);
        if($ir->user_id != Auth::id())
            abort(403);

        $ir_header = tInfaqRutin::destroy($id);
        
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
        $this->validate($request,[
            'bulan' => 'required',
            'tahun' => 'required',
            // 'ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',  
            // 'seperempat_ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            // // 'jimpitan' => 'nullable|regex:^[1-9][0-9]+^|not_in:0',
            // 'siar2_sdit' => 'nullable|regex:^[1-9][0-9]+^|not_in:0',
            
            'ir'=> 'required|numeric|min:100',
            'seperempat_ir'=> 'required|numeric|min:100',
            'jimpitan'=> 'sometimes|nullable|numeric|min:100',
            'siar2_sdit'=> 'sometimes|nullable|numeric|min:100',

            'organisasi' => 'required|numeric|min:100',
            'dhuafa' => 'required|numeric|min:100',
            'pembinaan_generus' => 'required|numeric|min:100',
            'bata_merah' => 'required|numeric|min:100',
            'beras_pondok' => 'required|numeric|min:100',
            'sodaqoh_kegiatan' => 'required|numeric|min:100',
            'ckm' => 'required|numeric|min:100',
            'peramutan_masjid' => 'required|numeric|min:100',
           
            'infaq_daerah' => 'sometimes|nullable|numeric|min:100',
            'infaq_desa' => 'sometimes|nullable|numeric|min:100',
            // 'jariyah_daerah' => 'sometimes|nullable|numeric|min:100',     
            // 'jariyah_desa' => 'sometimes|nullable|numeric|min:100',     
            // 'jariyah_kelompok' => 'sometimes|nullable|numeric|min:100',     
        ]);

        if($request->infaq_daerah){
            $this->validate($request,['infaq_daerah' => 'sometimes|nullable|numeric|min:100']);
        }
        if($request->infaq_desa){
            $this->validate($request,['infaq_desa' => 'sometimes|nullable|numeric|min:100']);
        }
        if($request->jariyah_daerah){
            $this->validate($request,['jariyah_daerah' => 'sometimes|nullable|numeric|min:100']);
        }
        if($request->jariyah_desa){
            $this->validate($request,['jariyah_desa' => 'sometimes|nullable|numeric|min:100']);
        }
        if($request->jariyah_kelompok){
            $this->validate($request,['jariyah_kelompok' => 'sometimes|nullable|numeric|min:100']);
        }


        $ir_header = tInfaqRutin::findOrFail($id);

        // dell all previous detail 

        $ir_details = tIrDetail::where('ir_id',$id)->get();

        foreach($ir_details as $dtl){
            $dtl->delete();
        }

        // dd($ir_details);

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

        // ORGANISASI
        $ir_detail_oragnisasi = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'ORGANISASI',
            'jumlah' => $request->organisasi
        ]);

        
        // DHUAFA
        $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'DHUAFA',
            'jumlah' => $request->dhuafa
        ]);

        // Pembinaan Generus
        $ir_detail_ppg = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'Pembinaan Generus',
            'jumlah' => $request->pembinaan_generus
        ]);

        // Beras Pondok
        $ir_detail_beras_pondok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'BERAS PONDOK',
            'jumlah' => $request->beras_pondok
        ]);

        // BATA MERAH
        $ir_detail_bata_merah = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'BATA MERAH',
            'jumlah' => $request->bata_merah
        ]);

        
        // SODAQOH KEGIATAN
        $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'SODAQOH KEGIATAN',
            'jumlah' => $request->sodaqoh_kegiatan
        ]);

        // PERAMUTAN MASJID
        $ir_detail_peramutan_masjid = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'PERAMUTAN MASJID',
            'jumlah' => $request->peramutan_masjid
        ]);

    
        // JATAH CKM
        $ir_detail_ckm = tIrDetail::create([
            'ir_id' => $ir_header->id,
            'nama_komponen' => 'CKM',
            'jumlah' => $request->ckm
        ]);

    
        // INFAQ DAERAH
        if($request->infaq_daerah){
            $ir_detail_infaq_daerah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'INFAQ DAERAH',
                'jumlah' => $request->infaq_daerah
            ]);
        }else{
            $ir_detail_infaq_daerah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'INFAQ DAERAH',
                'jumlah' => 0
            ]);
        }
       

        // INFAQ DESA
        if($request->infaq_desa){
            $ir_detail_infaq_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'INFAQ DESA',
                'jumlah' => $request->infaq_desa
            ]);
        }else{
            $ir_detail_infaq_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'INFAQ DESA',
                'jumlah' => 0
            ]);
        }
        

        // JARIYAH DAERAH
        if($request->jariyah_daerah){
            $ir_detail_jariyah_daerah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DAERAH',
                'jumlah' => $request->jariyah_daerah
            ]);
        }else{
            $ir_detail_jariyah_daerah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DAERAH',
                'jumlah' => 0
            ]);
        }

        // JARIYAH DESA
        if($request->jariyah_desa){
            $ir_detail_jariyah_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DESA',
                'jumlah' => $request->jariyah_desa
            ]);
        }else{
            $ir_detail_jariyah_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DESA',
                'jumlah' => 0
            ]);
        }

        // JARIYAH KELOMPOK
        if($request->jariyah_kelompok){
            $ir_detail_jariyah_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH KELOMPOK',
                'jumlah' => $request->jariyah_kelompok
            ]);
        }else{
            $ir_detail_jariyah_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH KELOMPOK',
                'jumlah' => 0
            ]);
        }
        

        $sum = tIrDetail::where('ir_id', $ir_header->id)->sum('jumlah');
        
        $ir_header->update([
            'jumlah_total' => $sum
        ]);

         // Store a success message in the session
        session()->flash('success', 'Form submitted successfully');

        Alert::success("Berhasil Menambahkan Data IR, Verifikasi Pembayaran oleh KU")->persistent("Close");
        return redirect()->route('infaq_rutin.index_mobile');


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
