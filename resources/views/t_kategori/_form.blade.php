<div class="row clearfix">
    <div class="col-sm-10">
        <div class="form-group form-float{{ $errors->has('deskripsi_kategori') ? 'has-error': '' }} ">
            {!! Form::label('deskripsi_kategori', 'Nama Kategori Kejadian', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('deskripsi_kategori', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('deskripsi_kategori', '<p class="error">:message</p>') !!}
        </div>
    </div>
    <div class="col-sm-10">
        <div class="form-group form-float{{ $errors->has('deskripsi_kategori') ? 'has-error': '' }} ">
            {!! Form::label('deskripsi_kategori', 'Deskripsi Kategori Kejadian', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('deskripsi', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('deskripsi', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}