<div class="row">
    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('nama_organisasi') ? 'has-error': '' }} ">
            {!! Form::label('nama_organisasi', 'Nama Organisasi ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nama_organisasi', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nama_organisasi', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('posisi') ? 'has-error': '' }} ">
            {!! Form::label('posisi', 'Posisi ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('posisi', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('posisi', '<p class="error">:message</p>') !!}
        </div>
    </div>
    
    <div class="col-sm-1">
        <div class="form-group form-float{{ $errors->has('tahun') ? 'has-error': '' }} ">
            {!! Form::label('tahun', 'Tahun ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tahun', null, ['class'=>'datepickerTahun2 form-control', 'placeholder' => 'Pilih Tahun']) !!}
            </div>
            {!! $errors->first('tahun', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('uraian_tugas') ? 'has-error': '' }} ">
            {!! Form::label('uraian_tugas', 'Uraian Tugas ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('uraian_tugas', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('uraian_tugas', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
    {!! Form::label('attachment','Lampiran Pengalaman Organisasi (format .PDF, maks 1mb)', ['class'=> 'form-label']) !!}
    {!! Form::file('attachment'); !!}
    {!! $errors->first('attachment', '<p class="error">:message</p>') !!}
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  