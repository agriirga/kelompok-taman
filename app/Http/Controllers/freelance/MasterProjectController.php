<?php

namespace App\Http\Controllers\freelance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\freelance\MasterProjectDataTable;
use App\mProject;

class MasterProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $view = 'freelance.master.project.';

    public function index(MasterProjectDataTable $dataTable)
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
            'project_code' => 'required',
            'project_description' => 'required'
        ]);

        $project = new mProject();
        $project->project_code = $request->project_code;
        $project->project_description = $request->project_description;
        $project->save();

        alert()->success('TAMBAH PROYEK ',' SUKSES')->persistent('Close');
        return redirect(route('master_project.index'));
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
        $project = mProject::find($id);
        
        return view($this->view.'edit')->with(compact('project'));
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
            'project_code' => 'required',
            'project_description' => 'required'
        ]);

        $project = mProject::find($id);
        $project->project_code = $request->project_code;
        $project->project_description = $request->project_description;
        $project->save();

        alert()->success('UBAH PROYEK ',' SUKSES')->persistent('Close');
        return redirect(route('master_project.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $project = mProject::find($id);
        $project->delete();

        alert()->warning('HAPUS PROYEK ',' SUKSES')->persistent('Close');
        return redirect(route('master_project.index'));
    }
}
