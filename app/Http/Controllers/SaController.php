<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\UserDataTable;
use App\User;
use App\JatahJamaahTaman;

use Alert;

class SaController extends Controller
{
    public function index(UserDataTable $dataTable){
        return $dataTable->render('infaq_rutin.sa.index');
    }

    public function resetPass($user_id){

        $user = User::findorFail($user_id);
        $user->update([
            'password' => bcrypt('taman')
        ]);
        
        Alert::success("Berhasil Rest Pass User : ". $user->name )->persistent("Close");
        return redirect()->route('sa.akun.index');
    }

    public function create(){
        return view('infaq_rutin.sa.create');
    }

    public function buatAkunBaru(Request $request){


        $this->validate($request,[
            'name' => 'required',
            'username' => 'required|unique:users,username',
            // 'email' => 'required|unique:users.email',
            'template_user_id' => 'required|exists:jatah_jm,user_id'
        ]);


        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->username,
            'password' => bcrypt('taman'),
            'verified' => 1
        ]);

        // create jatah 

        $jatah =  JatahJamaahTaman::where('user_id', $request->template_user_id)->first();;

        $jatah_user = $jatah->replicate();
        $jatah_user->user_id = $user->id;
        $jatah_user->save();

        Alert::success("Berhasil Membuat User : ". $user->name )->persistent("Close");
        return redirect()->route('sa.akun.index');

    }
}
