<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('skill_code') ? 'has-error': '' }} ">
            {!! Form::label('skill_code', 'Kode Keahlian ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('skill_code', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('skill_code', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('skill_description') ? 'has-error': '' }} ">
            {!! Form::label('skill_description', 'Deskripsi Keahlian ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('skill_description', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('skill_description', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  