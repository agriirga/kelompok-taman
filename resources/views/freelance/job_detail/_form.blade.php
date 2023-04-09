<div class="row-clearfix">
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Deskripsi Pekerjaan', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('description', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('qty') ? 'has-error': '' }} ">
            {!! Form::label('qty', 'Qty', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::number('qty', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('qty', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('value') ? 'has-error': '' }} ">
            {!! Form::label('value', 'Nilai Satuan (Rupiah)', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::number('value', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('value', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row-clearfix">
    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('duration') ? 'has-error': '' }} ">
            {!! Form::submit ('Submit Detail Pekerjaan',['class'=>'btn btn-primary waves-effect']) !!}  
        </div>
    </div>
</div>




