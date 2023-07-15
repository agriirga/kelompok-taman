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

Route::get('/privacy_policy', 'WelcomeController@privacy');
    


Auth::routes();




Route::group(['middleware' => ['web', 'auth','revalidate']],function(){
    
    Route::resource('infaq_rutin','IrController');
    Route::resource('user','UserController');
    
    Route::get('/myIrMobile', 'IrController@index_mobile')->name('infaq_rutin.index_mobile');
    Route::get('/infaq_rutin_edit_delete/{id}', 'IrController@editDelete')->name('infaq_rutin.edit_delete');
    
    Route::post('/infaq_rutin', 'IrController@store')->name('infaq_rutin.store');//->middleware('prevent.form.resubmission');
    Route::get('/', 'HomeController@index')->name('home');
    
    Route::get('/home', 'HomeController@index')->name('home');

    Route::resource('ku_verifikasi', 'KuController');
    Route::get('/sa/index', 'SaController@index')->name('sa.akun.index');
    Route::get('/sa/create_akun', 'SaController@create')->name('sa.akun.create');
    Route::post('/sa/store_akun', 'SaController@buatAkunBaru')->name('sa.akun.store');
   
    Route::get('/sa/reset/{id}', 'SaController@resetPass')->name('sa.akun.reset');
    

    Route::get('/ku/create_report_bulanan', 'KuController@createDataBulanan')->name('ku.create_data_bulanan');
    Route::post('/ku/download_report_bulanan/', 'KuController@downloadDataBulanan')->name('ku.download_data_bulanan');
    Route::get('/ku/create_manual', 'KuController@createIrManual')->name('ku.create_ir_manual');
    Route::post('/ku/store_manual', 'KuController@storeIrManual')->name('ku.store_ir_manual');//->middleware('prevent.form.resubmission');
    
    
});