<div class="row">
    <div class="col-sm-1">
        <div class="form-group form-float{{ $errors->has('periode_awal') ? 'has-error': '' }} ">
            {!! Form::label('periode_awal', 'Dari ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('periode_awal', null, ['class'=>'datepickerTahun1 form-control', 'placeholder' => 'Pilih Tahun']) !!}
            </div>
            {!! $errors->first('periode_awal', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-1">
        <div class="form-group form-float{{ $errors->has('periode_akhir') ? 'has-error': '' }} ">
            {!! Form::label('periode_akhir', 'Sampai ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('periode_akhir', null, ['class'=>'datepickerTahun2 form-control', 'placeholder' => 'Pilih Tahun']) !!}
            </div>
            {!! $errors->first('periode_akhir', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('tingkat_pendidikan') ? 'has-error': '' }} ">
            {!! Form::label('tingkat_pendidikan', 'Tingkat Pendidikan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tingkat_pendidikan', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('tingkat_pendidikan', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('sekolah') ? 'has-error': '' }} ">
            {!! Form::label('sekolah', 'Nama Instansi ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('sekolah', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('sekolah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">

        <div class="form-group form-float{{ $errors->has('jurusan') ? 'has-error': '' }} ">
            {!! Form::label('jurusan', 'Jurusan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('jurusan', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('jurusan', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('no_ijasah') ? 'has-error': '' }} ">
            {!! Form::label('no_ijasah', 'Nomor Ijasah ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('no_ijasah', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('no_ijasah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('nilai') ? 'has-error': '' }} ">
            {!! Form::label('nilai', 'Nilai ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nilai', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nilai', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
    {!! Form::label('attachment','Lampiran Ijasah dan Transkrip Nilai (format .PDF, maks 1mb)', ['class'=> 'form-label']) !!}
    {!! Form::file('attachment'); !!}
    {!! $errors->first('attachment', '<p class="error">:message</p>') !!}
</div>

{!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  