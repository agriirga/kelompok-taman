@if($status_dokumen == 1)
{{-- status dokumen 1 jika dokumen masih draft--}}
    <div class="form-group form-float{{ $errors->has('dokumen_status') ? 'has-error': '' }} ">
        {!! Form::label('dokumen_status', 'Keterangan', ['class'=>'form-label']) !!}
        {{--  <div class="form-line">  --}}
            {!! Form::select('dokumen_status', ['' => '']+
                App\mStatusLaporan::whereIn('id',[2,3])->pluck('description','id')->all(), null, 
            
            [ 'class' => 'js-selectize',
            'placeholder' => 'Pilih Status Laporan' ]) !!}
        {{--  </div>  --}}
        {!! $errors->first('dokumen_status', '
        <p class="help-block">:message</p>') !!}
    </div>

    <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
        <div class="form-line">
            {!! Form::label('description', 'Deskripsi', ['class'=>'form-label']) !!} 
            {!! Form::text('description', null, ['class'=>'form-control'])
            !!}
        </div>
        {!! $errors->first('description', '<p class="error">:message</p>') !!}
    </div>

    {!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}
@endif

@if($status_dokumen == 3 || $status_dokumen == 4)
{{-- status dokumen 3 jika dokumen sudah disetujui untuk diproses--}}
    <div class="form-group form-float{{ $errors->has('dokumen_status') ? 'has-error': '' }} ">
        {!! Form::label('dokumen_status', 'Keterangan', ['class'=>'form-label']) !!}
        {{--  <div class="form-line">  --}}
            {!! Form::select('dokumen_status', ['' => '']+
                App\mStatusLaporan::whereIn('id',[4,5])->pluck('description','id')->all(), null, 
            
            [ 'class' => 'js-selectize',
            'placeholder' => 'Pilih Status Laporan' ]) !!}
        {{--  </div>  --}}
        {!! $errors->first('dokumen_status', '
        <p class="help-block">:message</p>') !!}
    </div>

    <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
        <div class="form-line">
            {!! Form::label('description', 'Deskripsi', ['class'=>'form-label']) !!} 
            {!! Form::text('description', null, ['class'=>'form-control'])
            !!}
        </div>
        {!! $errors->first('description', '<p class="error">:message</p>') !!}
    </div>

    {!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}
@endif

