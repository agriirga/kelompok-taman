<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('nama_bahasa') ? 'has-error': '' }} ">
            {!! Form::label('nama_bahasa', 'Bahasa ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nama_bahasa', null, ['class'=>'form-control']) !!}
            </div>
            {!! $errors->first('nama_bahasa', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('sertifikat') ? 'has-error': '' }} ">
            {!! Form::label('sertifikat', 'Sertifikat ', ['class'=>'form-label']) !!}
            <div>
                {!! Form::select('sertifikat', ['1' => 'Ada', '0' => 'Tidak Ada'], null,[ 'class' => 'js-selectize', 'placeholder' => 'Pilih' ]) !!}
            </div>
            {!! $errors->first('sertifikat', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('skor') ? 'has-error': '' }} ">
            {!! Form::label('skor', 'Skor ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('skor', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('skor', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('keterangan') ? 'has-error': '' }} ">
            {!! Form::label('keterangan', 'Keterangan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('keterangan', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('keterangan', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-1">

        <div class="form-group form-float{{ $errors->has('tahun') ? 'has-error': '' }} ">
            {!! Form::label('tahun', 'Tahun ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tahun', null, ['class'=>'datepickerTahun1 form-control', 'placeholder' => 'Pilih Tahun']) !!}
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