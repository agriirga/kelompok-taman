<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('project_code') ? 'has-error': '' }} ">
            {!! Form::label('project_code', 'Kode Proyek ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('project_code', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('project_code', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('project_description') ? 'has-error': '' }} ">
            {!! Form::label('project_description', 'Deskripsi Proyek ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('project_description', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('project_description', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  