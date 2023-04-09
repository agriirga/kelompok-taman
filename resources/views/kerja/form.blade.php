<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('nama_perusahaan') ? 'has-error': '' }} ">
            {!! Form::label('nama_perusahaan', 'Nama Perusahaan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nama_perusahaan', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nama_perusahaan', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('tahun') ? 'has-error': '' }} ">
            {!! Form::label('tahun', 'Tahun ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tahun', null, ['class'=>'datepickerTahun2 form-control', 'placeholder' => 'Pilih Tahun']) !!}
            </div>
            {!! $errors->first('tahun', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('tahun_sampai') ? 'has-error': '' }} ">
            {!! Form::label('tahun_sampai', 'Tahun Akhir ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tahun_sampai', null, ['class'=>'datepickerTahun2 form-control', 'placeholder' => 'Pilih Tahun']) !!}
            </div>
            {!! $errors->first('tahun_sampai', '<p class="error">:message</p>') !!}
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
    
    {{-- <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('penghasilan') ? 'has-error': '' }} ">
            {!! Form::label('penghasilan', 'Penghasilan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('penghasilan', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('penghasilan', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}
</div>

<div class="row">
    <div class="col-sm-5">
        <h4>REFERENSI</h4>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('nama') ? 'has-error': '' }} ">
            {!! Form::label('nama', 'Nama ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nama', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nama', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('jabatan') ? 'has-error': '' }} ">
            {!! Form::label('jabatan', 'Jabatan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('jabatan', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('jabatan', '<p class="error">:message</p>') !!}
        </div>
    </div>
    
    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('telp_referensi') ? 'has-error': '' }} ">
            {!! Form::label('telp_referensi', 'Nomor Telepon ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('telp_referensi', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('telp_referensi', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-7">
        <div class="form-group form-float{{ $errors->has('jobdesc') ? 'has-error': '' }} ">
            {!! Form::label('jobdesc', 'Jobdesc ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('jobdesc', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('jobdesc', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
    {!! Form::label('attachment','Lampiran Surat Pengalaman Kerja (format .PDF, maks 1mb)', ['class'=> 'form-label']) !!}
    {!! Form::file('attachment'); !!}
    {!! $errors->first('attachment', '<p class="error">:message</p>') !!}
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  