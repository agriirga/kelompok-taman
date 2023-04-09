<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\tAttachmentUser;
use App\tPendidikanFormal;
use App\tBahasa;
use App\tPendidikanNonFormal;
use App\tOrganisasi;
use App\tPengalamanKerja;
use App\tFreelancerUserSkill;
use App\Model\mAttachmentType;

use Auth;
use Storage;

class ProfilFreelanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $view = 'user_freelance.';

    public function index()
    {
        $user = Auth::user();

        return redirect()->route('profil.user_freelance', $user->id);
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
        // dd($user);
        // $attachment = tAttachment::where('document_type_id','2')
        //     ->where('reference_id',$user->id)->first();
            
        return view($this->view.'edit')->with(compact('user'));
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

    public function indexUser($id)
    {
        $user = Auth::user();
        // dd($user);
        $pic = null;
        $pic_ktp = null;
        
        if($user->hasRole('freelance')){
            $doc_foto = mAttachmentType::where('document_code','FTO')->first();
            $foto = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', $doc_foto->id)->first();
            if(!is_null($foto)){
                $pic = Storage::get($foto->attachment->file_location);
            }

            $doc_ktp = mAttachmentType::where('document_code','KTP')->first();
            $ktp = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', $doc_ktp->id)->first();
            if(!is_null($ktp)){
                $pic_ktp = Storage::get($ktp->attachment->file_location);
            }

            $doc_npwp = mAttachmentType::where('document_code','FREELANCER_NPWP')->first();
            $npwp = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', $doc_npwp->id)->first();
            if(!is_null($npwp)){
                $pic_npwp = Storage::get($npwp->attachment->file_location);
            }

            $doc_pakta_int = mAttachmentType::where('document_code','FREELANCER_PI')->first();
            $pakta_int = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', $doc_pakta_int->id)->first();
            if(!is_null($pakta_int)){
                $pic_pakta_int = Storage::get($pakta_int->attachment->file_location);
            }

            $doc_nda = mAttachmentType::where('document_code','FREELANCER_SP')->first();
            $nda = tAttachmentUser::with('user','attachment')->where('user_id', $user->id)->where('attachment_type_id', $doc_nda->id)->first();
            if(!is_null($nda)){
                $pic_nda = Storage::get($nda->attachment->file_location);
            }

            $kerja = tPengalamanKerja::where('user_id',$user->id)->get();
            $kerja_count = tPengalamanKerja::where('user_id',$user->id)->count();

            $sertifikat = tPendidikanNonFormal::where('user_id',$user->id)->get();
            $sertifikat_count = tPendidikanNonFormal::where('user_id',$user->id)->count();

            $user_skill = tFreelancerUserSkill::with('skill')->where('user_id', $user->id)->get();

        }else{
            $doc_foto = mAttachmentType::where('document_code','FTO')->first();
            $foto = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', $doc_foto->id)->first();
            if(!is_null($foto)){
                $pic = Storage::get($foto->attachment->file_location);
            }

            $doc_ktp = mAttachmentType::where('document_code','KTP')->first();
            $ktp = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', $doc_ktp->id)->first();
            if(!is_null($ktp)){
                $pic_ktp = Storage::get($ktp->attachment->file_location);
            }

            $doc_npwp = mAttachmentType::where('document_code','FREELANCER_NPWP')->first();
            $npwp = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', $doc_npwp->id)->first();
            if(!is_null($npwp)){
                $pic_npwp = Storage::get($npwp->attachment->file_location);
            }

            $doc_pakta_int = mAttachmentType::where('document_code','FREELANCER_PI')->first();
            $pakta_int = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', $doc_pakta_int->id)->first();
            if(!is_null($pakta_int)){
                $pic_pakta_int = Storage::get($pakta_int->attachment->file_location);
            }

            $doc_nda = mAttachmentType::where('document_code','FREELANCER_SP')->first();
            $nda = tAttachmentUser::with('user','attachment')->where('user_id', $id)->where('attachment_type_id', $doc_nda->id)->first();
            if(!is_null($nda)){
                $pic_nda = Storage::get($nda->attachment->file_location);
            }

            $kerja = tPengalamanKerja::where('user_id',$id)->get();
            $kerja_count = tPengalamanKerja::where('user_id',$id)->count();

            $sertifikat = tPendidikanNonFormal::where('user_id',$id)->get();
            $sertifikat_count = tPendidikanNonFormal::where('user_id',$id)->count();

            $user_skill = tFreelancerUserSkill::with('skill')->where('user_id', $id)->get();
        }

        $user_freelance = User::find($id);
        
        return view($this->view.'index')->with(compact('user','kerja','user_freelance',
                                                        'kerja_count','pic','foto','ktp',
                                                        'pic_ktp','user_skill','npwp','sertifikat',
                                                        'sertifikat_count','nda','pic_nda','pakta_int',
                                                        'pic_pakta_int'));
    }
}
