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