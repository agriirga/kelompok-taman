<div class="row">
    <div class="col-sm-5">
        <div class="form-group form-float{{ $errors->has('nama_training') ? 'has-error': '' }} ">
            {!! Form::label('nama_training', 'Nama Training ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nama_training', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nama_training', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('institusi') ? 'has-error': '' }} ">
            {!! Form::label('institusi', 'Nama Institusi ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('institusi', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('institusi', '<p class="error">:message</p>') !!}
        </div>
    </div>

    {{-- <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('sertifikat') ? 'has-error': '' }} ">
            {!! Form::label('sertifikat', 'Sertifikat ', ['class'=>'form-label']) !!}
            <div>
                {!! Form::select('sertifikat', ['1' => 'Ada', '0' => 'Tidak Ada'], null,[ 'class' => 'js-selectize', 'placeholder' => 'Pilih' ]) !!}
            </div>
            {!! $errors->first('sertifikat', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('tahun') ? 'has-error': '' }} ">
            {!! Form::label('tahun', 'Tahun ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tahun', null, ['class'=>'datepickerTahun2 form-control', 'placeholder' => 'Pilih Tahun']) !!}
            </div>
            {!! $errors->first('tahun', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
    {!! Form::label('attachment','Lampiran (format .PDF, maks 1mb)', ['class'=> 'form-label']) !!}
    {!! Form::file('attachment'); !!}
    {!! $errors->first('attachment', '<p class="error">:message</p>') !!}
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  