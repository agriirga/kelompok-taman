<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\tPendidikanFormal;
use App\tBahasa;
use App\tPendidikanNonFormal;
use App\tOrganisasi;
use App\tPengalamanKerja;
use App\vKeshcDataPribadi;
use App\Model\tAttachment;
use App\Model\mAttachmentType;
use App\tAttachmentUser;
use App\Helper\AttachmentHelper;
use Carbon\Carbon;
use Auth;
use Alert;
use Storage;
use PDF;
use Excel;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $view = 'user.';

    public function index()
    {
        // return abort(403);
        
        // $today = Carbon::now(7)->toDateString();

        // if($today != '2020-11-28')
        //     return abort(403);

        $user = Auth::user();

        $attachment = tAttachment::where('document_type_id','2')
            ->where('reference_id',$user->id)->first();
        // dd($attachment);
        // if(!is_null($attachment)){
        //     $pic = Storage::get($attachment->file_location);
        
        //     return view($this->view.'index')->with(compact('user','pic','attachment'));
        // }else{

        //     return view($this->view.'index')->with(compact('user','attachment'));
        // }

        return redirect()->route('profil.user', $user->id);
            
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        $user = User::find($id);

        // $attachment = tAttachment::where('document_type_id','2')
        //     ->where('reference_id',$user->id)->first();
            
        return view('infaq_rutin.akun.edit')->with(compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id){
        
        // dd($request);

        $user = User::where('id', $id)->first();

        // 'email' => 'unique:table_name,email,' . $user->id

        $this->validate($request,[
            'username' => 'required|unique:users,email,' . $id,
            'password' => 'required'
        ]);

       
        $user->update([
            'email' => $request->username,
            'password' => bcrypt($request->password)
        ]);

      
        Alert::success("Berhasil Merubah Data Anda")->persistent("Close");
        // return redirect()->route('infaq_rutin.index');
        return redirect(route('infaq_rutin.index_mobile'));
    }

     public function update_freelancer(Request $request, $id)
    {
        $today = Carbon::now(7)->toDateString();

        if($today != '2020-11-28')
            return abort(403);

            
        $this->validate($request,[
            'attachment' => 'mimes:pdf|max:1000',
            'attachment_foto' => 'mimes:jpg,png|max:1000',
            'attachment_rekomendasi' => 'mimes:pdf|max:1000',
            'attachment_pakta' => 'mimes:pdf|max:1000',
            'attachment_pernyataan' => 'mimes:pdf|max:1000',
            'name' => 'required',
            'no_telp' => 'required'
        ]);

        $user = User::find($id);
        $user->name = $request->name;
        $user->nik = $request->nik;
        $user->nip = $request->nip;
        $user->alamat = $request->alamat;
        $user->tempat_lahir = $request->tempat_lahir;
        $user->tgl_lahir = $request->tgl_lahir;
        $user->jenis_kelamin = $request->jenis_kelamin;
        $user->status_nikah = $request->status_nikah;
        $user->agama = $request->agama;
        $user->kode_pos = $request->kode_pos;
        $user->no_telp = $request->no_telp;
        $user->save();
        
        if(!is_null($request->file('attachment'))){ // LAMPIRAN KTP

            $lampiran_ktp = tAttachmentUser::where('user_id', $user->id)
                ->where('attachment_type_id',2)->first();

            if(is_null($lampiran_ktp)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment;
                $attachment = $foto->saveAttachmentKtp($file, $user);  

                $doc_type = mAttachmentType::where('document_code','KTP')->first();

                $ktp_attachment = new tAttachmentUser();
                $ktp_attachment->attachment_id = $attachment->id;
                $ktp_attachment->user_id = $user->id;
                $ktp_attachment->attachment_type_id = $doc_type->id;
                $ktp_attachment->save();
            }else{
                $foto = new AttachmentHelper();
            
                $file = $request->attachment;
                $attachment = $foto->saveAttachmentKtp($file, $user);

                $lampiran_ktp->attachment_id = $attachment->id;
                $lampiran_ktp->save();
            }
            // Storage::delete($lampiran->file_location);
        }

        if(!is_null($request->file('attachment_foto'))){ // LAMPIRAN FOTO

            $lampiran_foto = tAttachmentUser::where('user_id', $user->id)
                ->where('attachment_type_id',7)->first();

            if(is_null($lampiran_foto)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_foto;
                $attachment = $foto->saveAttachmentFoto($file, $user);  

                $doc_type = mAttachmentType::where('document_code','FTO')->first();

                $foto_attachment = new tAttachmentUser();
                $foto_attachment->attachment_id = $attachment->id;
                $foto_attachment->user_id = $user->id;
                $foto_attachment->attachment_type_id = $doc_type->id;
                $foto_attachment->save();
            }else{
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_foto;
                $attachment = $foto->saveAttachmentFoto($file, $user);

                $lampiran_foto->attachment_id = $attachment->id;
                $lampiran_foto->save();
            }
            // Storage::delete($lampiran->file_location);
        }

        if(!is_null($request->file('attachment_rekomendasi'))){ // LAMPIRAN REKOMENDASI

            $lampiran_attachment_rekomendasi = tAttachmentUser::where('user_id', $user->id)
                ->where('attachment_type_id',9)->first();

            if(is_null($lampiran_attachment_rekomendasi)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_rekomendasi;
                $attachment = $foto->saveAttachmentRekom($file, $user);  

                $doc_type = mAttachmentType::where('document_code','KOM')->first();

                $foto_attachment = new tAttachmentUser();
                $foto_attachment->attachment_id = $attachment->id;
                $foto_attachment->user_id = $user->id;
                $foto_attachment->attachment_type_id = $doc_type->id;
                $foto_attachment->save();
            }else{
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_rekomendasi;
                $attachment = $foto->saveAttachmentRekom($file, $user);

                $lampiran_attachment_rekomendasi->attachment_id = $attachment->id;
                $lampiran_attachment_rekomendasi->save();
            }
            // Storage::delete($lampiran->file_location);
        }

        if(!is_null($request->file('attachment_pakta'))){ // LAMPIRAN REKOMENDASI

            $lampiran_attachment_pakta = tAttachmentUser::where('user_id', $user->id)
                ->where('attachment_type_id',8)->first();

            if(is_null($lampiran_attachment_pakta)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_pakta;
                $attachment = $foto->saveAttachmentPakta($file, $user);  

                $doc_type = mAttachmentType::where('document_code','PIN')->first();

                $foto_attachment = new tAttachmentUser();
                $foto_attachment->attachment_id = $attachment->id;
                $foto_attachment->user_id = $user->id;
                $foto_attachment->attachment_type_id = $doc_type->id;
                $foto_attachment->save();
            }else{
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_pakta;
                $attachment = $foto->saveAttachmentPakta($file, $user);

                $lampiran_attachment_pakta->attachment_id = $attachment->id;
                $lampiran_attachment_pakta->save();
            }
            // Storage::delete($lampiran->file_location);
        }

        if(!is_null($request->file('attachment_pernyataan'))){ // LAMPIRAN REKOMENDASI

            $lampiran_attachment_pernyataan = tAttachmentUser::where('user_id', $user->id)
                ->where('attachment_type_id',10)->first();

            if(is_null($lampiran_attachment_pernyataan)){
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_pernyataan;
                $attachment = $foto->saveAttachmentPernyataan($file, $user);  

                $doc_type = mAttachmentType::where('document_code','PER')->first();

                $foto_attachment = new tAttachmentUser();
                $foto_attachment->attachment_id = $attachment->id;
                $foto_attachment->user_id = $user->id;
                $foto_attachment->attachment_type_id = $doc_type->id;
                $foto_attachment->save();
            }else{
                $foto = new AttachmentHelper();
            
                $file = $request->attachment_pernyataan;
                $attachment = $foto->saveAttachmentPernyataan($file, $user);

                $lampiran_attachment_pernyataan->attachment_id = $attachment->id;
                $lampiran_attachment_pernyataan->save();
            }
            // Storage::delete($lampiran->file_location);
        }
        
        
        
        Alert::success("Berhasil Ubah Data Pribadi")->persistent("Close");
        return redirect()->route('profil.user', $user->id);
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

    public function indexUser($id)
    {
        /*$today = Carbon::now(7)->toDateString();

        if($today != '2020-11-28')
            return abort(403);
        */
        $user = Auth::user();
        
        $foto = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 7)->first();
        if(!is_null($foto)){
            $pic = Storage::get($foto->attachment->file_location);
        }

        $ktp = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 2)->first();
        if(!is_null($ktp)){
            $pic_ktp = Storage::get($ktp->attachment->file_location);
        }

        $rekomendasi = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 9)->first();
        if(!is_null($rekomendasi)){
            $pic_rekomendasi = Storage::get($rekomendasi->attachment->file_location);
        }

        $pakta = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 8)->first();
        if(!is_null($pakta)){
            $pic_pakta = Storage::get($pakta->attachment->file_location);
        }

        $pernyataan = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 10)->first();
        if(!is_null($pernyataan)){
            $pic_pernyataan = Storage::get($pernyataan->attachment->file_location);
        }

        $skck = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 11)->first();
        if(!is_null($skck)){
            $pic_skck = Storage::get($skck->attachment->file_location);
        }

        $sehat = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 12)->first();
        if(!is_null($sehat)){
            $pic_sehat = Storage::get($sehat->attachment->file_location);
        }
        
        $formal = tPendidikanFormal::where('user_id',$user->id)->get();
        $formal_count = tPendidikanFormal::where('user_id',$user->id)->count();
        
        $bahasa = tBahasa::where('user_id',$user->id)->get();
        $bahasa_count = tBahasa::where('user_id',$user->id)->count();

        $non = tPendidikanNonFormal::with('attachment')->where('user_id',$user->id)->get();
        $non_count = tPendidikanNonFormal::where('user_id',$user->id)->count();

        $organisasi = tOrganisasi::where('user_id',$user->id)->get();
        $organisasi_count = tOrganisasi::where('user_id',$user->id)->count();

        $kerja = tPengalamanKerja::where('user_id',$user->id)->get();
        $kerja_count = tPengalamanKerja::where('user_id',$user->id)->count();

        return view($this->view.'index')->with(compact('user','formal','formal_count',
                                                        'bahasa','bahasa_count','non','non_count',
                                                        'organisasi','organisasi_count','kerja',
                                                        'kerja_count','pic','foto','ktp','pic_ktp',
                                                        'rekomendasi','pic_rekomendasi','pakta',
                                                        'pic_pakta','pernyataan','pic_pernyataan',
                                                        'skck','pic_skck','sehat','pic_sehat'));
    }

    public function showPdf($id){

        $user = Auth::user();

        $today = Carbon::today();
        $year_birth = Carbon::parse($user->tgl_lahir);
        $age = Carbon::now()->diffInYears($year_birth);

        $pendidikan = tPendidikanFormal::with('user','attachment')->where('user_id', $user->id)->get();
        $bahasa = tBahasa::with('user','attachment')->where('user_id',$user->id)->get();
        $non = tPendidikanNonFormal::with('user','attachment')->where('user_id',$user->id)->get();
        $organisasi = tOrganisasi::where('user_id',$user->id)->get();
        $kerja = tPengalamanKerja::where('user_id',$user->id)->get();

        $ktp = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 2)->first();
        $foto = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 7)->first();
        $rekomendasi = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 9)->first();
        $pakta = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 8)->first();
        $pernyataan = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', 10)->first();
        
        $pdf = PDF::loadView('cv.pdf', compact('pendidikan','user','age','bahasa','non','organisasi','kerja','foto','ktp','rekomendasi','pakta','pernyataan'));
        
        $pdf->setPaper('A4', 'potrait');
        $pdf->getDomPDF()->set_option("enable_php", true);
        
        return $pdf->stream('CV.pdf');
    }

    public function downloadAllUser(){

        $user = User::whereNotIn('name',['admin'])->get();
        
        Excel::create('Daftar Pelamar Rekrutmen PT INKA (Persero)', function ($excel) use ($user) {
            // Set properties
            $excel->setTitle('Daftar Pelamar Rekrutmen PT INKA (Persero)')
                ->setCreator('REKRUTMENT PT INKA (Persero)')
                ->setCompany('PT INKA (Persero)')
                ->setDescription('Rekrutmen');

            $excel->sheet('Pelamar ',function($sheet) use ($user){
                $row = 1;
                $sheet->row($row,['Nama','NIP','NIK','Tempat Lahir','Tgl Lahir','Usia','Jenis Kelamin','Status','Agama','Alamat','Kode Pos','No. Telepon','E-mail']);
                
                foreach ($user as $us){
                    $year_birth = Carbon::parse($us->tgl_lahir);
                    $sheet->row(++$row,[
                        $us->name,
                        $us->nip,
                        $us->nik,
                        $us->tempat_lahir,
                        $us->tgl_lahir,
                        $age = Carbon::now()->diffInYears($year_birth),
                        $us->jenis_kelamin,
                        $us->status_nikah,
                        $us->agama,
                        $us->alamat,
                        $us->kode_pos,
                        $us->no_telp,
                        $us->email
                    ]);
                }
            });

            $excel->sheet('Pendidikan Terakhir ',function($sheet) use ($user){
                $row = 1;
                $sheet->row($row,['Nama','NIP','NIK','Periode Awal','Periode Akhir','Tingkat Pendidikan','Nama Instansi / Sekolah','Jurusan','No. Ijasah','Nilai']);
                
                foreach ($user as $us){
                    $pendidikan = tPendidikanFormal::where('user_id',$us->id)->first();
                    if(!is_null($pendidikan)){
                        $sheet->row(++$row,[
                            $us->name,
                            $us->nip,
                            $us->nik,
                            Carbon::parse($pendidikan->periode_awal)->format('Y'),
                            Carbon::parse($pendidikan->periode_akhir)->format('Y'),
                            $pendidikan->tingkat_pendidikan,
                            $pendidikan->sekolah,
                            $pendidikan->jurusan,
                            $pendidikan->no_ijasah,
                            $pendidikan->nilai,
                        ]);
                    }else{
                        $sheet->row(++$row,[
                            $us->name,
                            $us->nip,
                            $us->nik
                        ]);
                    }
                }
            });

            $excel->sheet('Penguasaan Bahasa Asing ',function($sheet) use ($user){
                $row = 1;
                $sheet->row($row,['Nama','NIP','NIK','Tahun','Bahasa']);
                
                foreach ($user as $us){
                    $bahasa = tBahasa::where('user_id',$us->id)->get();
                    if(!is_null($bahasa)){
                        foreach ($bahasa as $bhs) {
                            $sheet->row(++$row,[
                                $us->name,
                                $us->nip,
                                $us->nik,
                                Carbon::parse($bhs->tahun)->format('Y'),
                                $bhs->nama_bahasa
                            ]);
                        }
                    }else{
                        $sheet->row(++$row,[
                            $us->name,
                            $us->nip,
                            $us->nik
                        ]);
                    }
                }
            });

            $excel->sheet('Pendidikan Non Formal ',function($sheet) use ($user){
                $row = 1;
                $sheet->row($row,['Nama','NIP','NIK','Tahun','Nama Training','Institusi']);
                
                foreach ($user as $us){
                    $training = tPendidikanNonFormal::where('user_id',$us->id)->get();
                    if(!is_null($training)){
                        foreach ($training as $train) {
                            $sheet->row(++$row,[
                                $us->name,
                                $us->nip,
                                $us->nik,
                                Carbon::parse($train->tahun)->format('Y'),
                                $train->nama_training,
                                $train->institusi
                            ]);
                        }
                    }else{
                        $sheet->row(++$row,[
                            $us->name,
                            $us->nip,
                            $us->nik
                        ]);
                    }
                }
            });

            $excel->sheet('Pengalaman Organisasi ',function($sheet) use ($user){
                $row = 1;
                $sheet->row($row,['Nama','NIP','NIK','Tahun','Nama Organisasi','Posisi','Uraian Tugas']);
                
                foreach ($user as $us){
                    $training = tOrganisasi::where('user_id',$us->id)->get();
                    if(!is_null($training)){
                        foreach ($training as $train) {
                            $sheet->row(++$row,[
                                $us->name,
                                $us->nip,
                                $us->nik,
                                Carbon::parse($train->tahun)->format('Y'),
                                $train->nama_organisasi,
                                $train->posisi,
                                $train->uraian_tugas
                            ]);
                        }
                    }else{
                        $sheet->row(++$row,[
                            $us->name,
                            $us->nip,
                            $us->nik
                        ]);
                    }
                }
            });

            $excel->sheet('Penglaman Kerja ',function($sheet) use ($user){
                $row = 1;
                $sheet->row($row,['Nama','NIP','NIK','Periode Awal','Periode Akhir','Posisi','Penghasilan','Jobdesc']);
                
                foreach ($user as $us){
                    $pengalaman = tPengalamanKerja::where('user_id',$us->id)->get();
                    if(!is_null($pengalaman)){
                        foreach ($pengalaman as $ex) {
                            $sheet->row(++$row,[
                                $us->name,
                                $us->nip,
                                $us->nik,
                                Carbon::parse($ex->tahun)->format('Y'),
                                Carbon::parse($ex->tahun_sampai)->format('Y'),
                                $ex->posisi,
                                $ex->penghasilan,
                                $ex->jobdesc
                            ]);
                        }
                    }else{
                        $sheet->row(++$row,[
                            $us->name,
                            $us->nip,
                            $us->nik
                        ]);
                    }
                }
            });
        })->export('xlsx');
    }

    public function viewExcel(){
        $user = User::whereNotIn('name',['admin'])->get();
        
        foreach ($user as $key => $us) {
            $pendidikan = tPendidikanFormal::where('user_id', $us->id)->first();
        }

        Excel::create('Daftar Pelamar Rekrutmen PT INKA (Persero)', function ($excel) use ($user, $pendidikan) {
            // Set properties
            $excel->setTitle('Daftar Pelamar Rekrutmen PT INKA (Persero)')
                ->setCreator('REKRUTMENT PT INKA (Persero)')
                ->setCompany('PT INKA (Persero)')
                ->setDescription('Rekrutmen');

            $excel->sheet('Pelamar ',function($sheet) use ($user){
                $sheet->loadView('excel.pelamar')->with('user',$user);
            });

            $excel->sheet('Pendidikan Terakhir ',function($sheet) use ($user){
                $sheet->loadView('excel.pendidikan')->with('user',$user);
            });

            $excel->sheet('Pendidikan Terakhir ',function($sheet) use ($user){
                $sheet->loadView('excel.kerja');
            });
        })->export('xlsx');
    }
}
