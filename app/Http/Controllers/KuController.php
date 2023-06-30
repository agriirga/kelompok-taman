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

    public function createIrManual()
    {
        $yearNow = Carbon::today()->year;
        $tahun = [$yearNow => $yearNow];
        
        // $jatah = JatahJamaahTaman::where('user_id', $user_id)->first();
        
        return view('infaq_rutin.ku.create_ir.create')->with(compact('tahun'));
    }

    /*
    public function storeIrManual(){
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

            'organisasi' => 'sometimes|numeric|min:100',
            'dhuafa' => 'sometimes|numeric|min:100',
            'pembinaan_generus' => 'sometimes|numeric|min:100',
            'bata_merah' => 'sometimes|numeric|min:100',
            'beras_pondok' => 'sometimes|numeric|min:100',
            'sodaqoh_kegiatan' => 'sometimes|numeric|min:100',
            'ckm' => 'sometimes|numeric|min:100',
            'peramutan_masjid' => 'sometimes|numeric|min:100',
           
            // 'infaq_desa' => 'sometimes|nullable|numeric|min:100',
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
                'nama_komponen' => 'INFAQ DESA',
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
        }

        // JARIYAH DESA
        if($request->jariyah_desa){
            $ir_detail_jariyah_desa = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH DESA',
                'jumlah' => $request->jariyah_desa
            ]);
        }

        // JARIYAH KELOMPOK
        if($request->jariyah_kelompok){
            $ir_detail_jariyah_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JARIYAH KELOMPOK',
                'jumlah' => $request->jariyah_kelompok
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
    */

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
