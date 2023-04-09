<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\freelance\MasterSkillDataTable;
use App\mFreelanceSkill;

class MasterSkillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $view = 'freelance.master.skill.';

    public function index(MasterSkillDataTable $dataTable)
    {
        return $dataTable->render($this->view .'index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view($this->view.'create');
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
            'skill_code' => 'required',
            'skill_description' => 'required'
        ]);

        $skill = new mFreelanceSkill();
        $skill->skill_code = $request->skill_code;
        $skill->skill_description = $request->skill_description;
        $skill->save();

        alert()->success('TAMBAH KEAHLIAN ',' SUKSES')->persistent('Close');
        return redirect(route('master_skill.index'));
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
        $skill = mFreelanceSkill::find($id);
        
        return view($this->view.'edit')->with(compact('skill'));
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
            'skill_code' => 'required',
            'skill_description' => 'required'
        ]);

        $skill = mFreelanceSkill::find($id);
        $skill->skill_code = $request->skill_code;
        $skill->skill_description = $request->skill_description;
        $skill->save();

        alert()->success('UBAH KEAHLIAN ',' SUKSES')->persistent('Close');
        return redirect(route('master_skill.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $skill = mFreelanceSkill::find($id);
        $skill->delete();

        alert()->warning('HAPUS KEAHLIAN ',' SUKSES')->persistent('Close');
        return redirect(route('master_skill.index'));
    }
}
