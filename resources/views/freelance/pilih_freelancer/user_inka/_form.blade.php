<div class="row-clearfix">
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Catatan Justifikasi Pemilihan Freelancer', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('description', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div>

    
    {{-- <div class="col-sm-8">
        <div class="form-group{{ $errors->has('lampiran_pembayaran') ? 'has-error' : '' }}">
            {!! Form::label('lampiran_pembayaran','Lampiran Pembayaran', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
            {!! Form::file('lampiran_pembayaran' ,['accept'=>"application/pdf"]) !!} 
            {!! $errors-> first('lampiran_pembayaran', '<p class="help-block">:message</p>') !!}
            </div>
        </div>
    </div> --}}

    
    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('duration') ? 'has-error': '' }} ">
            {{-- {!! Form::submit ('Submit Review',['class'=>'btn btn-primary waves-effect']) !!}   --}}
            {!! Form::submit ('PILIH',['class'=>'btn btn-primary waves-effect',
                'onclick'=>"return confirm('Apakah anda yakin akan Memilih Freelancer ini ?')"]) !!}  
        </div>
    </div>
</div>



