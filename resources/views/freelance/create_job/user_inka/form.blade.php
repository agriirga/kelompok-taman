<div class="row">
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('title') ? 'has-error': '' }} ">
            {!! Form::label('title', 'Judul Pekerjaan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('title', is_null($job) ? null : $job->title, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('title', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('project') ? 'has-error': '' }} ">
            {!! Form::label('project', 'Projek ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::select ('project', $project_code->pluck('project','id'),is_null($job) ? null : $job->project_id,[
                    'class' => 'js-selectize',
                    'placeholder' => 'Pilih Projek',
                    ]) 
                !!}  
            </div>
            {!! $errors->first('project', '<p class="error">:message</p>') !!}
        </div>
    </div>

</div>

<div class="row">
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('duration') ? 'has-error': '' }} ">
            {!! Form::label('duration', 'Lama Pekerjaan(Hari)', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::number('duration', is_null($job) ? null : $job->duration, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('title', '<p class="error">:message</p>') !!}
        </div>
    </div>
    {{-- <div class="col-sm-6">
        <div class= "form-group form-float{{ $errors->has('tags') ? 'has-error': '' }} ">
            {!! Form::label('tags', 'Keahlian yang dibutuhkan', ['class'=>'form-label']) !!}
                @if($job)
                    {!! Form::select ('tags[]', $taglist
                        ,$job_taglist,
                    [
                        'class' => 'multi-selectize',
                        'placeholder' => 'Pilih Keahlian yang dibutuhkan',
                        'multiple' => 'multiple',
                        'id' => 'tags',
                        'value' => 'Hello , Duo'
                    ]) !!}  
                @else
                {!! Form::select ('tags[]', [''=>'']
                ,null,[
                    'class' => 'multi-selectize',
                    'placeholder' => 'Pilih Keahlian yang dibutuhkan',
                    'multiple' => 'multiple',
                    'id' => 'tags',
                    'value' => 'Hello , Duo'
                ]) !!}
                @endif
                {!! $errors->first('tags', '<p class= "error">:message</p>') !!}
                
        </div>
    </div> --}}

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('skills') ? 'has-error': '' }} ">
            {!! Form::label('skills', 'Keahlian ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::select ('skills[]', App\mFreelanceSkill::get()->pluck('skill_description','id'),is_null($job) ? null : $project_skill,[
                    'class' => 'multi-selectize',
                    'multiple' => 'multiple',
                    'placeholder' => 'Pilih Keahlian yang dibutuhkan',
                    ]) 
                !!}  
            </div>
                {!! $errors->first('skills', '<p class="error">:message</p>') !!}
        </div>
    </div>


{{-- <div class= "form-group{{ $errors->has('wbs') ? 'has-error': '' }} ">
    {!! Form::label('wbs', 'Kode WBS', ['class'=>'col-md-4 control-label']) !!}
    <div class = 'col-md-5'>    
        {!! Form::select('wbs[]', ['' => ''], null, [
            'class' => 'multi-selectize',
            'multiple' => 'multiple',
            'placeholder' => 'Pilih WBS',
            'id' => 'wbs_id'])
        !!}
    {!! $errors->first('wbs', '<p class="error">:message</p>') !!}
    </div>
</div> --}}


</div>


<div class="row">
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Deskripsi Pekerjaan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('description',is_null($job) ? null : $job->description , ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    @if(!is_null($job))
        @if($job->mrp_attachment_id)
            <div class="col-sm-6">
                <div class="form-group">
                    {!! Form::label('lampiran_proposal','File Proposal (Existing)', ['class'=> 'col-md-4 control-label']) !!}
                    <div class="col-md-5">
                        <p> : <a href="{{ route('freelance_job.download_file', $job->mrp_attachment_id) }}" > Download Proposal</a></p>
                    </div>
                </div>
            </div>
        @endif

        @if($job->job_attachment_id)
            <div class="col-sm-6">
                <div class="form-group">
                    {!! Form::label('lampiran_pekerjaan','File Deskripsi Pekerjaan (Existing)', ['class'=> 'col-md-4 control-label']) !!}
                    <div class="col-md-5">
                        <p> : <a href="{{ route('freelance_job.download_file', $job->job_attachment_id) }}" > Download Deskripsi Pekerjaan</a></p>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

<div class="row">
    <div class="col-sm-6">
        <div class="form-group{{ $errors->has('lampiran_proposal') ? 'has-error' : '' }}">
            {!! Form::label('lampiran_proposal','File Proposal', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
            {!! Form::file('lampiran_proposal' ,['accept'=>"application/pdf"]) !!} 
            {{-- {!! $errors-> first('extension', '<p class="help-block">:message</p>') !!}  --}}
            {!! $errors-> first('lampiran_proposal', '<p class="help-block">:message</p>') !!}
            </div>
        </div>
    </div>

    <div class="col-sm-6">
        <div class="form-group{{ $errors->has('lampiran_pekerjaan') ? 'has-error' : '' }}">
            {!! Form::label('lampiran_pekerjaan','File Deskripsi Pekerjaan', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
            {!! Form::file('lampiran_pekerjaan' ,['accept'=>"application/pdf"]) !!} 
            {!! $errors-> first('extension', '<p class="help-block">:message</p>') !!} 
            {!! $errors-> first('lampiran_pekerjaan', '<p class="help-block">:message</p>') !!}
            </div>
        </div>
    </div>
</div>




{!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  


