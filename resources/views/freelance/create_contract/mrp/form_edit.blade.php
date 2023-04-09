<div class="row-clearfix">
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('start_date') ? 'has-error': '' }} ">
            {!! Form::label('start_date', 'Tanggal Mulai', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('start_date', null, ['class'=>'datepicker form-control', 'placeholder' => 'Pilih Tanggal Mulai']) !!}
                
            </div>
            {!! $errors->first('start_date', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('finish_date') ? 'has-error': '' }} ">
            {!! Form::label('finish_date', 'Tanggal Selesai', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('finish_date', null, ['class'=>'datepicker form-control', 'placeholder' => 'Pilih Tanggal Selesai']) !!}
                
            </div>
            {!! $errors->first('finish_date', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-6">
        <div class="form-group">
            {!! Form::label('lampiran_contract','File Kontrak ', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
                <p> : <a href="{{ route('freelance_job.download_file', $job_deal->contract_attachment_id) }}" > Download File Kontrak</a></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-6">
        <div class="form-group{{ $errors->has('lampiran_kontrak') ? 'has-error' : '' }}">
            {!! Form::label('lampiran_kontrak','Upload File Kontrak', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
            {!! Form::file('lampiran_kontrak' ,['accept'=>"application/pdf"]) !!} 
            {{-- {!! $errors-> first('extension', '<p class="help-block">:message</p>') !!}  --}}
            {!! $errors-> first('lampiran_kontrak', '<p class="help-block">:message</p>') !!}
            </div>
        </div>
    </div>
</div>

<div class="row-clearfix">
    <div class="col-sm-6">
        {!! Form::submit ('Simpan',['class'=>'btn btn-danger waves-effect', 'onclick'=> "return confirm('Yakin akan Simpan ?')"]) !!}
    </div>
</div>


