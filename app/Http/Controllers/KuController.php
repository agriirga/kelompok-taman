<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\DaftarIrDataTable;

use Carbon\Carbon;
use App\tInfaqRutin;
use App\mBulan;
use App\tVerifikasiIr;
use App\tIrDetail;
use App\User;

use Alert;
use Excel;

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
        $lastYear = Carbon::today()->year -1 ;
        
        // $jatah = JatahJamaahTaman::where('user_id', $user_id)->first();
        
        return view('infaq_rutin.ku.create_ir.create')->with(compact('tahun'));
    }

    public function createDataBulanan(){
        $yearNow = Carbon::today()->year;
        $lastYear = Carbon::today()->year -1 ;
        
        $tahun = [$lastYear => $lastYear , $yearNow => $yearNow];
        
        
        // $jatah = JatahJamaahTaman::where('user_id', $user_id)->first();
        
        return view('infaq_rutin.ku.lap_bulanan.create')->with(compact('tahun'));
    }

    public function transformIrData($ir, $verif){
        $ir_detail = collect();

        if($ir->detail){
            foreach($ir->detail as $detail){
                $ir_detail->prepend($detail->jumlah,$detail->nama_komponen);
            }
        }else{
            return null;
        }

    
        return $ir_detail;
    }


    public function mergingAllIr(){

    }


    public function downloadDataBulanan(Request $request){

        
        $this->validate($request,[
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;



        // $list_ir_verified = tVerifikasiIr::with('ir_header.detail')->where('month',$bulan)->where('year',$tahun)->get();

        
        $list_ir_verified = tVerifikasiIr::with('ir_header.detail','bulan')->where('month',$bulan)->where('year',$tahun)->get();

        $data  = $list_ir_verified->sortBy('ir_header.user_id');

        $nama_bulan = mBulan::find($bulan);
        //->selectRaw('sum(ir_header.detail.ir) as sum, users_editor_id'));
      
        // foreach($data as $key => $value){
        //     if($key =="")
        //         continue;

        //     dd($data, $key, $value->pluck('ir_header.detail')->groupBy('nama_komponen'));

        // }

        // dd($data);

            $ir_collect = array();
           
            $file_ir = Excel::create('Data IR Terverifikasi Bulan_'.$nama_bulan->nama_bulan.'_Tahun_'. $tahun, 
                    function($excel) use ($list_ir_verified, $bulan, $tahun, $ir_collect){

                        $excel->setTitle('Data_IR_'.$bulan.'_tahun_'. $tahun);
                        $excel->setCreator('Kelompok Taman');

                        
                    

                        $excel->sheet('Data IR',function($sheet) use ($list_ir_verified, $ir_collect){
                            $row = 1;

                            /*$sheet->setColumnFormat(array(
                                'D:U' => 'Rp #.##,00',
                            ));*/

                            
                            $sheet->setAllBorders('thin');

                            $sheet->row($row,['Nama','Bulan','Keterangan','IR','1/4 IR','Jimpitan','SDIT','Organisasi','Dhuafa','Pembinaan Generus',
                                'Beras Pondok','Bata Merah','Sodaqoh Kegiatan','Peramutan Masjid','CKM','Infaq Daerah','Infaq Kelompok','Jariyah Daerah', 'Jariyah Desa','Jariyah Kelompok','TOTAL']);

                            $total_ir = 0;
                            $total_seperempat_ir = 0;
                            $total_jimpitan = 0;
                            $total_sdit= 0;
                            $total_organisasi = 0;
                            $total_dhuafa =0;
                            $total_pembinaan_generus = 0;
                            $total_beras_pondok = 0;
                            $total_bata_merah =0;
                            $total_sodaqoh_kegiatan =0;
                            $total_peramutan_masjid =0;
                            $total_ckm = 0;
                            $total_infaq_daerah= 0;
                            $total_infaq_desa = 0;
                            $total_jariyah_daerah=0;
                            $total_jariyah_desa=0;
                            $total_jariyah_kelompok=0;

                            $total_sum = 0;


                            foreach($list_ir_verified as $verif){

                                if(is_null($verif->ir_header))
                                    continue;

                                $ir_detail = $this->transformIrData($verif->ir_header, $verif);
                                                   
                                $ir = $ir_detail["IR"];
                                    
                                $total_ir+=$ir;
                                
                                $seperempat_ir = $ir_detail["1/4 IR"];
                                $total_seperempat_ir +=$seperempat_ir;

                                $jimpitan = isset($ir_detail["JIMPITAN"]) ? $ir_detail["JIMPITAN"] : 0 ;
                                $total_jimpitan += $jimpitan;

                                $sdit = isset($ir_detail["SIAR-SIAR SDIT"]) ? $ir_detail["SIAR-SIAR SDIT"] :0;
                                $total_sdit+= $sdit;

                                $organisasi = isset($ir_detail["ORGANISASI"]) ?$ir_detail["ORGANISASI"] :0 ;
                                $total_organisasi+= $organisasi;

                                $dhuafa = isset($ir_detail["DHUAFA"]) ? $ir_detail["DHUAFA"] :0;
                                $total_dhuafa+=$dhuafa;
                                
                                $pembinaan_generus = isset($ir_detail["Pembinaan Generus"]) ? $ir_detail["Pembinaan Generus"] : 0;
                                $total_pembinaan_generus+=$pembinaan_generus;
                                
                                $beras_pondok = isset($ir_detail["BERAS PONDOK"]) ? $ir_detail["BERAS PONDOK"] :0 ;
                                $total_beras_pondok += $beras_pondok;

                                $bata_merah = isset($ir_detail["BATA MERAH"]) ? $ir_detail["BATA MERAH"] :0;
                                $total_bata_merah +=$bata_merah;
                                
                                $sodaqoh_kegiatan = isset($ir_detail["SODAQOH KEGIATAN"]) ? $ir_detail["SODAQOH KEGIATAN"] :0;
                                $total_sodaqoh_kegiatan += $sodaqoh_kegiatan;

                                $peramutan_masjid = isset($ir_detail["PERAMUTAN MASJID"])  ? $ir_detail["PERAMUTAN MASJID"] : 0;
                                $total_peramutan_masjid +=$peramutan_masjid;

                                $ckm = isset($ir_detail["CKM"])  ? $ir_detail["CKM"] : 0;
                                $total_ckm +=$ckm;
                                
                                $infaq_daerah = isset($ir_detail["INFAQ DAERAH"])  ? $ir_detail["INFAQ DAERAH"] : 0 ;
                                $total_infaq_daerah +=$infaq_daerah;

                                $infaq_desa = isset($ir_detail["INFAQ DESA"])  ? $ir_detail["INFAQ DESA"] : 0 ;
                                
                                $infaq_kelompok = isset($ir_detail["INFAQ KELOMPOK"])  ? $ir_detail["INFAQ KELOMPOK"] : 0 ;
                                
                                if($infaq_kelompok>0)
                                    $infaq_desa = $infaq_kelompok;
                                
                                $total_infaq_desa+=$infaq_desa;

                                $jariyah_daerah =isset($ir_detail["JARIYAH DAERAH"])  ? $ir_detail["JARIYAH DAERAH"] : 0 ;
                                $total_jariyah_daerah += $jariyah_daerah;
                                
                                $jariyah_desa = isset($ir_detail["JARIYAH DESA"])  ?$ir_detail["JARIYAH DESA"] : 0 ;
                                $total_jariyah_desa +=$jariyah_desa;

                                $jariyah_kelompok = isset($ir_detail["JARIYAH KELOMPOK"])  ?$ir_detail["JARIYAH KELOMPOK"] : 0;
                                $total_jariyah_kelompok +=$jariyah_kelompok;

                                $total_row =  $verif->ir_header->jumlah_total;
                                $total_sum += $total_row;
                                

                                $ir_data = collect([
                                    'bulan' => 1,
                                    'ket' => $verif->ir_header->month->nama_bulan . ' - ' . $verif->ir_header->tahun .';',
                                    'ir' => $ir,    
                                    'seperempat_ir' => $seperempat_ir,
                                    'jimpitan' => $jimpitan,
                                    'sdit' =>   $sdit,
                                    'organisasi' =>   $organisasi,
                                    'dhuafa' =>   $dhuafa,
                                    'pembinaan_generus'=>   $pembinaan_generus,
                                    'beras_pondok' =>    $beras_pondok,
                                    'bata_merah' =>     $bata_merah, 
                                    'sodaqoh_kegiatan' =>    $sodaqoh_kegiatan,
                                    'peramutan_masjid' =>   $peramutan_masjid,
                                    'ckm' =>   $ckm,
                                    'infaq_daerah' =>  $infaq_daerah,
                                    'infaq_desa' =>$infaq_desa,
                                    'jariyah_daerah' =>  $jariyah_daerah,
                                    'jariyah_desa' =>  $jariyah_desa,
                                    'jariyah_kelompok' => $jariyah_kelompok,
                                    'total_row' =>$total_row,   
                                
                                ]);

                                if(!isset($ir_collect[$verif->ir_header->user->username])) {
                                    $ir_collect[$verif->ir_header->user->username] = $ir_data;
                                }else{
                                    $ir_collect = $this->mergeIrDetailDataByUsername($verif->ir_header->user->username, $ir_collect, $ir_data);
                                }
                            }


                            foreach($ir_collect as $username => $irc){
                                $user = User::where('username' , $username)->first();

                                $sheet->row(++$row,[
                                        $user->name,
                                        $irc['bulan'],
                                        $irc['ket'],
                                        $irc['ir'],
                                        $irc['seperempat_ir'],
                                        $irc['jimpitan'],
                                        $irc['sdit'],
                                        $irc['jimpitan'],
                                        $irc['dhuafa'],
                                        $irc['pembinaan_generus'],
                                        $irc['beras_pondok'],
                                        $irc['bata_merah'], 
                                        $irc['sodaqoh_kegiatan'],
                                        $irc['peramutan_masjid'],
                                        $irc['ckm'],
                                        $irc['infaq_daerah'],
                                        $irc['infaq_desa'],
                                        $irc['jariyah_daerah'],
                                        $irc['jariyah_desa'],
                                        $irc['jariyah_kelompok'],
                                        $irc['total_row']                                        
                                    ]
                                );
                            }

                            $merge = "A" . strval($row+1) . ":C". strval($row+1);
                            $sheet->mergeCells($merge);

                            $total = "A" . strval($row+1) . ":U". strval($row+1);
                            

                            $sheet->getStyle($total)->getFont()->setBold(true);

                            $sheet->row(++$row,[
                                "TOTAL",
                                "",
                                "",
                                $total_ir,
                                $total_seperempat_ir,
                                $total_jimpitan,
                                $total_sdit,
                                $total_organisasi,
                                $total_dhuafa,
                                $total_pembinaan_generus,
                                $total_beras_pondok,
                                $total_bata_merah, 
                                $total_sodaqoh_kegiatan,
                                $total_peramutan_masjid,
                                $total_ckm,
                                $total_infaq_daerah,
                                $total_infaq_desa,
                                $total_jariyah_daerah,
                                $total_jariyah_desa,
                                $total_jariyah_kelompok,
                                $total_sum
                                // $total_verif->ir_header->jumlah_total,                                        
                                ]
                            );



                            
                           
                                                        

                        });
            
            })->export('xlsx');//,storage_path('exports\inka'),true);


        
        
    }


    public function mergeIrDetailDataByUsername($username, $ir_collect, $ir_data){
        
        // dd($ir_collect[$username]["ir"], $ir_data["ir"]);

        foreach($ir_collect[$username] as $key=> $value){
            if (is_numeric($ir_collect[$username][$key]))
                $ir_collect[$username][$key] = $ir_collect[$username][$key] + $ir_data[$key]; 
            else
                $ir_collect[$username][$key] = $ir_collect[$username][$key] . " " .  $ir_data[$key]; 
        }

        return $ir_collect;       
    }


    public function storeIrManual(Request $request){
        $this->validate($request,[
            'user_id' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
            // 'ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',  
            // 'seperempat_ir' => 'required|regex:^[1-9][0-9]+^|not_in:0',
            // // 'jimpitan' => 'nullable|regex:^[1-9][0-9]+^|not_in:0',
            // 'siar2_sdit' => 'nullable|regex:^[1-9][0-9]+^|not_in:0',
            
            'ir'=> 'required|numeric|min:100',
            'seperempat_ir'=> 'required|numeric|min:100',
            // 'jimpitan'=> 'sometimes|nullable|numeric|min:100',
            // 'siar2_sdit'=> 'sometimes|nullable|numeric|min:100',

            // 'organisasi' => 'sometimes|numeric|min:100',
            // 'dhuafa' => 'sometimes|numeric|min:100',
            // 'pembinaan_generus' => 'sometimes|numeric|min:100',
            // 'bata_merah' => 'sometimes|numeric|min:100',
            // 'beras_pondok' => 'sometimes|numeric|min:100',
            // 'sodaqoh_kegiatan' => 'sometimes|numeric|min:100',
            // 'ckm' => 'sometimes|numeric|min:100',
            // 'peramutan_masjid' => 'sometimes|numeric|min:100',
            
            // 'infaq_daerah' => 'sometimes|nullable|numeric|min:100',
            // 'infaq_desa' => 'sometimes|nullable|numeric|min:100',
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

        // if($request->jariyah_daerah){
        //     $this->validate($request,['jariyah_daerah' => 'sometimes|nullable|numeric|min:100']);
        // }
        // if($request->jariyah_desa){
        //     $this->validate($request,['jariyah_desa' => 'sometimes|nullable|numeric|min:100']);
        // }
        // if($request->jariyah_kelompok){
        //     $this->validate($request,['jariyah_kelompok' => 'sometimes|nullable|numeric|min:100']);
        // }

        $ir_header = tInfaqRutin::create([
            'user_id' => $request->user_id,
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
        if($request->siar2_sdit){
            $ir_detail_sdit = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'SIAR-SIAR SDIT',
                'jumlah' => $request->siar2_sdit
            ]);
        }else{
            $ir_detail_sdit = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'SIAR-SIAR SDIT',
                'jumlah' => 0
            ]);
        }
        

        // Jimpitan
        if($request->jimpitan){
            $ir_detail_jimpitan = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JIMPITAN',
                'jumlah' => $request->jimpitan
            ]);
        }else{
            $ir_detail_jimpitan = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'JIMPITAN',
                'jumlah' => 0
            ]);
        }
        

        // ORGANISASI
        if($request->organisasi){
            $ir_detail_oragnisasi = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'ORGANISASI',
                'jumlah' => $request->organisasi
            ]);
        }else{
            $ir_detail_oragnisasi = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'ORGANISASI',
                'jumlah' => 0
            ]);
        }
        

        
        // DHUAFA
        if($request->dhuafa){
            $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'DHUAFA',
                'jumlah' => $request->dhuafa
            ]);
        }else{
            $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'DHUAFA',
                'jumlah' => 0
            ]);
        }
        

        // Pembinaan Generus
        if($request->pembinaan_generus){
            $ir_detail_ppg = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'Pembinaan Generus',
                'jumlah' => $request->pembinaan_generus
            ]);
        }else{
            $ir_detail_ppg = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'Pembinaan Generus',
                'jumlah' => 0
            ]);
        }
        

        // Beras Pondok
        if($request->beras_pondok){
            $ir_detail_beras_pondok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'BERAS PONDOK',
                'jumlah' => $request->beras_pondok
            ]);
        }else{
            $ir_detail_beras_pondok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'BERAS PONDOK',
                'jumlah' => 0
            ]);
        }
        

        // BATA MERAH
        if($request->bata_merah){
            $ir_detail_bata_merah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'BATA MERAH',
                'jumlah' => $request->bata_merah
            ]);
        }else{
            $ir_detail_bata_merah = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'BATA MERAH',
                'jumlah' => 0
            ]);
        }
        

        
        // SODAQOH KEGIATAN
        if($request->sodaqoh_kegiatan){
            $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'SODAQOH KEGIATAN',
                'jumlah' => $request->sodaqoh_kegiatan
            ]);
    
        }else{
            $ir_detail_sodaqoh_daerah_desa_kelompok = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'SODAQOH KEGIATAN',
                'jumlah' => 0
            ]);
            
        }
        
        // PERAMUTAN MASJID
        if($request->peramutan_masjid){
            $ir_detail_peramutan_masjid = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'PERAMUTAN MASJID',
                'jumlah' => $request->peramutan_masjid
            ]);
        }else{
            $ir_detail_peramutan_masjid = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'PERAMUTAN MASJID',
                'jumlah' => 0
            ]);
        }
        

    
        // JATAH CKM
        if($request->ckm){
            $ir_detail_ckm = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'CKM',
                'jumlah' => $request->ckm
            ]);
        }else{
            $ir_detail_ckm = tIrDetail::create([
                'ir_id' => $ir_header->id,
                'nama_komponen' => 'CKM',
                'jumlah' => 0
            ]);
        }

    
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
            'jumlah_total' => $sum,
            'status_id' => 1 // verifikasi
        ]);

        
        //verifikasi
        $verifikasi = tVerifikasiIr::create([
            'ir_id' => $ir_header->id,
            'month' => $request->bulan,
            'year' => $request->tahun,
        ]);


         // Store a success message in the session
        session()->flash('success', 'Form submitted successfully');

        Alert::success("Berhasil Menambahkan & Verifikasi Data IR oleh KU ")->persistent("Close");
        return redirect()->route('ku_verifikasi.index');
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
