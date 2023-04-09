<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\freelance\VerificationUserDataTable;
use App\User;
use App\Helper\FreelanceHelper;

class VerificationUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $view = 'freelance.verif.';

    public function index(VerificationUserDataTable $dataTable)
    {
        $fh = new FreelanceHelper();
        $fh->getFreelanceCount();

        return $dataTable->render($this->view .'index');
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
        //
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

    public function VerifUser($id){
        $user = User::find($id);
        $user->is_verified = 1;
        $user->save();

        alert()->success('VERIVIKASI ',' SUKSES')->persistent('Close');
        return redirect(route('profil.user_freelance', $id));

        
    }
}
