<div class="row">
    <div class="col-sm-5">
        <div class="form-group form-float{{ $errors->has('nama_pejabat') ? 'has-error': '' }} ">
            {!! Form::label('nama_pejabat', 'Nama ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nama_pejabat', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nama_pejabat', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-5">
        <div class="form-group form-float{{ $errors->has('deskripsi_jabatan') ? 'has-error': '' }} ">
            {!! Form::label('deskripsi_jabatan', 'Jabatan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('deskripsi_jabatan', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('deskripsi_jabatan', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  