<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/





/*
Route::get('/', [
    'as' => 'home',
    'uses' => 'HomeController@index'
]);

Route::get('/laporkan', function () {
    return view('laporkan');
});*/



/*  email verification */
/*
Route::group(['middleware' => ['web', 'auth', 'isEmailVerified']], function () {
	// Verification
	Route::get('register/verify', 		  'App\Http\Controllers\Auth\RegisterController@verify')->name('verifyEmailLink');
	Route::get('register/verify/resend',  'App\Http\Controllers\Auth\RegisterController@showResendVerificationEmailForm')->name('showResendVerificationEmailForm');
	Route::post('register/verify/resend', 'App\Http\Controllers\Auth\RegisterController@resendVerificationEmail')->name('resendVerificationEmail')->middleware('throttle:2,1');
});
*/

Route::get('/download_syarat',[
    'as' => 'syarat.download',
    'uses' => 'freelance\FileFreelancerController@downloadSyarat' 
]);


Route::group(['middleware' => ['web', 'auth', 'isEmailVerified']], function () {
	// Verification
	Route::get('register/verify', 		  'App\Http\Controllers\Auth\RegisterController@verify')->name('verifyEmailLink');
	Route::get('register/verify/resend',  'App\Http\Controllers\Auth\RegisterController@showResendVerificationEmailForm')->name('showResendVerificationEmailForm');
    Route::post('register/verify/resend', 'App\Http\Controllers\Auth\RegisterController@resendVerificationEmail')->name('resendVerificationEmail')->middleware('throttle:2,1');
});

Auth::routes();

Route::get('/admin', function()
{
	return view('auth.login');
});

// Route::resource('lapor','LaporController');

Route::post('/welcome/store_message', [
    'as' => 'welcome.store',
    'uses' => 'WelcomeController@store'
]);


Route::resource('infaq_rutin','IrController');

Route::group(['middleware' => ['web', 'auth','isEmailVerified']],function(){

    Route::get('/', 'HomeController@index')->name('home');

    Route::get('/pengumuman', 'PengumumanController@index')->name('pengumuman.index');

    Route::get('/pengumuman_utama', [
        'as' => 'pengumuman.halaman_utama',
        'uses' => 'PengumumanController@indexPengumuman'
    ]);

    Route::get('/pengumuman_utama/create_pengumuman', [
        'as' => 'pengumuman.create',
        'uses' => 'PengumumanController@createPengumuman'
    ]);

    Route::post('/pengumuman/store_pengumuman', [
        'as' => 'store.pengumuman',
        'uses' => 'PengumumanController@storePengumuman'
    ]);

    Route::get('/pengumuman_utama/edit_pengumuman/{id}', [
        'as' => 'pengumuman.edit',
        'uses' => 'PengumumanController@editPengumuman'
    ]);

    Route::put('/pengumuman/update_pengumuman/{id}', [
        'as' => 'update.pengumuman',
        'uses' => 'PengumumanController@updatePengumuman'
    ]);

    Route::get('/pengumuman/active_pengumuman/{id}', [
        'as' => 'active.pengumuman',
        'uses' => 'PengumumanController@activePengumuman'
    ]);

    // download lampiran pengumuman
    Route::get('/lampiran_download/{id}',[
        'as' => 'download.pengumuman', 
        'uses' => 'FileController@downloadPengumuman' 
    ]);

    // delete lampiran pengumuman
    Route::get('/lampiran_delete/{id}/', [
        'as' => 'delete.pengumuman',
        'uses' => 'FileController@deletePengumuman'
    ]);

    Route::get('/home', 'HomeController@index')->name('home');

    Route::resource('t_appointment','tAppointmentController');

    Route::get('/appointment/{id}', [
        'as' => 'approve.meet',
        'uses' => 'tAppointmentController@approvedMeeting'
    ]);


    Route::resource('manage_faq','AdminFaqController');

    Route::post('/manage_faq/store_answer/{question_id}', [
        'as' => 'manage_faq.store_answer',
        'uses' => 'AdminFaqController@storeAnswer'
    ]);

    Route::put('/manage_faq/update_answer/{answer_id}', [
        'as' => 'update.answer',
        'uses' => 'AdminFaqController@updateAnswer'
    ]);

    Route::delete('/manage_faq/delete_answer/{answer_id}', [
        'as' => 'manage_faq.destroy_answer',
        'uses' => 'AdminFaqController@destroyAnswer'
    ]);

    Route::resource('user','UserController');

    Route::get('/profil_user/{id}', [
        'as' => 'profil.user',
        'uses' => 'UserController@indexUser'
    ]);

    Route::get('/download_user/all_user',[
        'as' => 'download.user',
        'uses' => 'UserController@downloadAllUser' 
    ]);

    Route::get('/view_user/user_all',[
        'as' => 'view.all',
        'uses' => 'UserController@viewExcel' 
    ]);

    Route::resource('master_user','MasterUserController');
    
    Route::resource('division','DivisionController');

    Route::resource('pendidikan_formal','tPendidikanFormalController');

    Route::get('/delete_pendidikan/{id}/', [
        'as' => 'formal.delete',
        'uses' => 'tPendidikanFormalController@deletePendidikanFormal'
    ]);


    /* download tpa */

    Route::get('/download_tpa/$2y$10$yfyEuvnw0Bz3NM4xer4dzeV3ICXm2Xhng61n8vfLyuYtdDBb8JP6O',[
        'as' => 'tpa.download',
        'uses' => 'FileController@downloadTpa' ]);

    Route::get('/download_attachment_formal/{attachment_id}',[
        'as' => 'formal.download',
        'uses' => 'FileController@downloadIjasah' ]);

    Route::get('/download_attachment_org/{attachment_id}',[
        'as' => 'org.download',
        'uses' => 'FileController@downloadOrg' ]);

    Route::resource('bahasa','tBahasaController');

    Route::get('/delete_bahasa/{id}/', [
        'as' => 'bahasa.delete',
        'uses' => 'tBahasaController@deleteBahasa'
    ]);

    Route::get('/download_attachment_bahasa/{attachment_id}',[
        'as' => 'bahasa.download',
        'uses' => 'FileController@downloadBahasa' ]);

    Route::resource('pendidikan_nonformal','tPendidikanNonFormalController');

    Route::get('/delete_non_formal/{id}/', [
        'as' => 'non_formal.delete',
        'uses' => 'tPendidikanNonFormalController@deleteNonformal'
    ]);

    Route::get('/download_attachment_non/{attachment_id}',[
        'as' => 'non.download',
        'uses' => 'FileController@downloadTrain' ]);

    Route::get('/download_attachment_work/{attachment_id}',[
        'as' => 'work.download',
        'uses' => 'FileController@downloadWork' ]);

    Route::get('/download_template_rekom',[
        'as' => 'rekom_temp.download',
        'uses' => 'FileController@downloadRekomendasi' ]);        

    Route::get('/download_template_pernyataan',[
        'as' => 'pernyataan_temp.download',
        'uses' => 'FileController@downloadPernyataan' ]);

    Route::get('/download_ktp/{id}/',[
        'as' => 'ktp.download',
        'uses' => 'FileController@downloadKtp' ]);

    Route::get('/download_npwp/{id}/',[
        'as' => 'npwp.download',
        'uses' => 'FileController@downloadNpwp' ]);

    Route::get('/download_surat_sehat',[
        'as' => 'surat_sehat.download',
        'uses' => 'FileController@downloadSuratSehat' ]);

    Route::get('/download_skck',[
        'as' => 'skck.download',
        'uses' => 'FileController@downloadSkck' ]);

    Route::get('/download_surat_rekomendasi',[
        'as' => 'rekom_surat.download',
        'uses' => 'FileController@downloadSuratRekomendasi' ]);

    Route::get('/download_surat_pernyataan',[
        'as' => 'surat_pernyataan.download',
        'uses' => 'FileController@downloadSuratPernyataan' ]);

    Route::post('/upload_attachment_user',[
        'as' => 'upload.attachment',
        'uses' => 'FileController@UploadAttachment' ]);

    Route::resource('organisasi','tOrganisasiController');

    Route::get('/delete_organisasi/{id}/', [
        'as' => 'organisasi.delete',
        'uses' => 'tOrganisasiController@deleteOrganisasi'
    ]);

    Route::resource('kerja','tKerjaController');

    Route::get('/delete_kerja/{id}/', [
        'as' => 'kerja.delete',
        'uses' => 'tKerjaController@deleteKerja'
    ]);

    Route::get('/cv/{id}', [
        'as' => 'show.cv',
        'uses' => 'UserController@showPdf'
    ]);

    Route::get('/download_zip/user/{id}',[
        'as' => 'download.zip',
        'uses' => 'FileController@downloadZip' ]);

    Route::get('/draft_freelance_job',[
        'as' => 'freelance_job.draft',
        'uses' => 'freelance\CreateJobController@draftIndex' ]);

    Route::get('/contract_freelance_job',[
        'as' => 'freelance_job.contract',
        'uses' => 'freelance\CreateJobController@contractIndex' ]);

    Route::resource('freelance_job','freelance\CreateJobController');
    
    Route::post('/freelance_job/store_dtl/{job_id}',[
        'as' => 'freelance_job.store_detail',
        'uses' => 'freelance\CreateJobController@storeDtl' ]);

        
    Route::get('/freelance_job/delete_dtl/{id}/', [
        'as' => 'freelance_job.delete_dtl',
        'uses' => 'freelance\CreateJobController@delDtl'
    ]);

    Route::get('/freelance_job/release_job/{id}/', [
        'as' => 'freelance_job.release_job',
        'uses' => 'freelance\CreateJobController@releaseJob'
    ]);

    Route::get('/freelance_job/pilih_freelance/{applciat_id}/', [
        'as' => 'freelance_job.pilih_freelancer',
        'uses' => 'freelance\CreateJobController@pilihFreelancer'
    ]);


    Route::get('/freelance_job/download_file/{id}/', [
        'as' => 'freelance_job.download_file',
        'uses' => 'freelance\CreateJobController@downloadFile'
    ]);

    Route::get('/lampiran_download/{attachment_id}',[
        'as' => 'download.freelancer', 
        'uses' => 'FileController@downloadFreelancerFile' 
    ]);

    Route::resource('user_freelance','freelance\UserFreelanceController');

    Route::get('/user_freelance/view_freelancer_job/{user_id}/{job_id}', [
        'as' => 'user_freelance.view_freelancer_for_job',
        'uses' => 'freelance\UserFreelanceController@viewPilihFreelancer'
    ]);

    Route::post('/user_freelance/pilih_freelancer_job/{user_id}/{job_id}', [
        'as' => 'user_freelance.store_freelancer_for_job',
        'uses' => 'freelance\UserFreelanceController@storePilihFreelancer'
    ]);

    Route::post('/user_freelance_job/apply_job/{id}/', [
        'as' => 'freelance_job.apply_job',
        'uses' => 'freelance\UserFreelanceController@approveJob'
    ]);

    Route::get('/user_freelance_job/publish_job/{id}/', [
        'as' => 'freelance_job.publish_job',
        'uses' => 'freelance\UserFreelanceController@publishJob'
    ]);

    Route::resource('profil_freelance','freelance\ProfilFreelanceController');

    Route::get('/user_freelance_job/profil/{id}', [
        'as' => 'profil.user_freelance',
        'uses' => 'freelance\ProfilFreelanceController@indexUser'
    ]);

    Route::get('/job_ready_bapp/index/', [
        'as' => 'job_ready_bapp.index',
        'uses' => 'freelance\MrpKontrakController@indexBapp'
    ]);

    Route::get('/job_ready_payment/index/', [
        'as' => 'job_ready_payment.index',
        'uses' => 'freelance\KeuController@indexPayment'
    ]);

    Route::post('/freelance_job/koreksi_mrp/{job_id}',[
        'as' => 'freelance_job.koreksi_mrp',
        'uses' => 'freelance\CreateJobController@koreksiMrp' ]);

    Route::post('/mrp_kontrak/store/{job_id}',[
        'as' => 'mrp_kontrak.store_contract',
        'uses' => 'freelance\MrpKontrakController@storeContract' ]);



    Route::get('/mrp_kontrak/view/{job_id}',[
        'as' => 'mrp_kontrak.view_contract',
        'uses' => 'freelance\MrpKontrakController@viewContract' ]);

    Route::get('/mrp_kontrak/edit/{job_deal_id}',[
        'as' => 'mrp_kontrak.edit_contract',
        'uses' => 'freelance\MrpKontrakController@editContract' ]);

    Route::put('/mrp_kontrak/update/{job_deal_id}',[
        'as' => 'mrp_kontrak.update_contract',
        'uses' => 'freelance\MrpKontrakController@updateContract' ]);

    Route::get('/create_bapp/view/{job_id}',[
        'as' => 'mrp.create_bapp',
        'uses' => 'freelance\MrpKontrakController@CreateBapp' ]);

     Route::get('/show_bapp/{bapp_id}',[
        'as' => 'mrp.show_bapp',
        'uses' => 'freelance\MrpKontrakController@showBapp' ]);

    Route::post('/create_bapp/store/{job_review_id}',[
        'as' => 'mrp.store_bapp',
        'uses' => 'freelance\MrpKontrakController@storeBapp' ]);

    Route::resource('freelancer','freelance\FreelancerController');

    Route::get('freelancer_bapp',[
        'as' => 'freelancer_bapp.index',
        'uses' => 'freelance\FreelancerController@indexBapp' ]);

    Route::get('my_job',[
        'as' => 'freelancer.my_job',
        'uses' => 'freelance\FreelancerController@indexMyJob' ]);


    Route::get('/freelancer/progress_job/{job_dtl_id}',[
        'as' => 'freelancer.progress_job',
        'uses' => 'freelance\FreelancerController@progressJob' ]);

    Route::post('/freelancer/store_progress/{job_dtl_id}',[
        'as' => 'freelancer.store_progress',
        'uses' => 'freelance\FreelancerController@storeProgress' ]);
    
    Route::post('/freelancer/submit_job/{job_id}',[
        'as' => 'freelancer.submit_job',
        'uses' => 'freelance\FreelancerController@submitJob' ]);


    Route::get('/freelancer/review_job/{job_dtl_id}',[
        'as' => 'freelancer.review_job',
        'uses' => 'freelance\UserFreelanceController@reviewJob' ]);    
        
    Route::resource('skill_user','freelance\FreelanceSkillController');        
        
    Route::post('/user_inka/store_review/{job_dtl_id}',[
        'as' => 'user_inka.store_review',
        'uses' => 'freelance\UserFreelanceController@storeReview' ]);

    Route::post('/user_inka/submit_review/{job_id}',[
        'as' => 'user_inka.submit_review',
        'uses' => 'freelance\UserFreelanceController@submitReview' ]);

    Route::resource('master_skill','freelance\MasterSkillController');

    Route::resource('verif','freelance\VerificationUserController');

    Route::get('/verif_user/{id}', [
        'as' => 'verif.user',
        'uses' => 'freelance\VerificationUserController@VerifUser'
    ]);

    Route::resource('master_project','freelance\MasterProjectController');

    Route::resource('keu','freelance\KeuController');

    Route::get('/keu_view_job/{job_id}', [
        'as' => 'keu.view_contract',
        'uses' => 'freelance\KeuController@viewContract'
    ]);

    Route::get('/keu_view_job_done/{job_id}', [
        'as' => 'keu.view_job_done',
        'uses' => 'freelance\KeuController@viewJobDone'
    ]);

    Route::post('/keu_store_payment/store/{job_done_id}',[
        'as' => 'keu.store_payment',
        'uses' => 'freelance\KeuController@storePayment' ]);

    Route::resource('admin_add_pejabat','freelance\AdminPejabatController');

    Route::get('/active_mrp/{id}', [
        'as' => 'active.mrp',
        'uses' => 'freelance\AdminPejabatController@activedMrp'
    ]);

    Route::get('/download_template_nda',[
        'as' => 'nda_temp.download',
        'uses' => 'FileController@downloadNda' 
    ]);

    Route::get('/download_template_perjanjian',[
        'as' => 'perjanjian_temp.download',
        'uses' => 'FileController@downloadPerjanjian' 
    ]);

    Route::get('/download_nda/{id}/',[
        'as' => 'nda.download',
        'uses' => 'FileController@downloadFileNda' 
    ]);

    Route::get('/download_pakta_integritas/{id}/',[
        'as' => 'pakta_int.download',
        'uses' => 'FileController@downloadFilePaktaInt' 
    ]);


    Route::get('/verifikasi_ttd/{type_dokumen}/{base64_email}/{base64_nomor_dokumen}',[
        'as' => 'ttd.verifikasi',
        'uses' => 'freelance\TtdController@verifikasi' 
    ]);

    Route::resource('master_telepon','freelance\MasterTelephoneController');
    
});