<div class="row">
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('no_telp') ? 'has-error': '' }} ">
            {!! Form::label('no_telp', 'Nomor Telepon ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('no_telp', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('no_telp', '<p class="error">:message</p>') !!}
            <i><b>format : 08XXXXXXXXXX </b></i>
        </div>
    </div>
</div>

{!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  