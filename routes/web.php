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




Auth::routes();

Route::get('/admin', function()
{
	return view('auth.login');
});


Route::group(['middleware' => ['web', 'auth', 'revalidate']],function(){
    
    Route::resource('infaq_rutin','IrController');
    Route::resource('user','UserController');
    
    Route::get('/myIrMobile', 'IrController@index_mobile')->name('infaq_rutin.index_mobile');
    Route::get('/infaq_rutin_edit_delete/{id}', 'IrController@editDelete')->name('infaq_rutin.edit_delete');
    
    Route::post('/infaq_rutin', 'IrController@store')->name('infaq_rutin.store')->middleware('prevent.form.resubmission');
    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/home', 'HomeController@index')->name('home');

    Route::resource('ku_verifikasi', 'KuController');
    // Route::put('/ku_verifikasi/{id}' , 'IrController@verifikasi')->name('infaq_rutin.verifikasi')->middleware('prevent.form.resubmission');
    
});