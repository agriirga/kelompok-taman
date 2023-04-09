
<div class="row-clearfix">
    {{-- <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Catatan Keterangan Draft Pekerjaan', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('description', null , ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}
    
   

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('tanggal_mulai') ? 'has-error': '' }} ">
            {!! Form::label('tanggal_mulai', 'Tanggal Mulai', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tanggal_mulai', null, ['class'=>'datepicker form-control', 'placeholder' => 'Pilih Tanggal Mulai']) !!}
                
            </div>
            {!! $errors->first('tanggal_mulai', '<p class="error">:message</p>') !!}
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('tanggal_selesai') ? 'has-error': '' }} ">
            {!! Form::label('tanggal_selesai', 'Tanggal Selesai', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tanggal_selesai', null, ['class'=>'datepicker form-control', 'placeholder' => 'Pilih Tanggal Selesai']) !!}
                
            </div>
            {!! $errors->first('tanggal_selesai', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-6">
        <div class="form-group{{ $errors->has('lampiran_kontrak') ? 'has-error' : '' }}">
            {!! Form::label('lampiran_kontrak','File Kontrak', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
            {!! Form::file('lampiran_kontrak' ,['accept'=>"application/pdf"]) !!} 
            {{-- {!! $errors-> first('extension', '<p class="help-block">:message</p>') !!}  --}}
            {!! $errors-> first('lampiran_kontrak', '<p class="help-block">:message</p>') !!}
            </div>
        </div>
    </div>

    <div class="col-sm-6">
        
        {!! Form::submit ('Simpan',['class'=>'btn btn-danger waves-effect', 'onclick'=> "return confirm('Yakin akan Simpan ?')"]) !!}  
    </div>

    

    
</div>


{{-- {!! Form::submit ('Terbitkan',['class'=>'btn btn-success waves-effect']) !!}   --}}


