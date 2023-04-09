<div class="row">
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('meeting_plan') ? 'has-error': '' }} ">
            {!! Form::label('meeting_plan', 'Appointment Date', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('meeting_plan', null, ['class'=>'datepicker form-control', 'placeholder' => 'Choose Date']) !!}
                
            </div>
            {!! $errors->first('meeting_plan', '<p class="error">:message</p>') !!}
        </div>
    </div>
    
    <div class="col-sm-8">
        <div class="form-group form-float{{ $errors->has('divisi_id') ? 'has-error': '' }} ">
            {!! Form::label('divisi_id', 'Division ', ['class'=>'form-label']) !!}
                {!! Form::select('divisi_id', ['' => '']+App\Model\mDivision::pluck('div_name','id')->all(), null, [ 'class' => 'js-selectize', 'placeholder' => 'Choose Division' ]) !!}
            {!! $errors->first('divisi_id', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>



<div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
    {!! Form::label('description', 'Appointment Purpose Description ', ['class'=>'form-label']) !!}
    <div class="form-line">
        {!! Form::textarea('description', null, ['class'=>'form-control']) !!} 
    </div>
    {!! $errors->first('description', '<p class="error">:message</p>') !!}
</div>

<div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
    {!! Form::label('attachment','Document Rapid Test ', ['class'=> 'form-label']) !!}
    {!! Form::file('attachment'); !!}
    {!! $errors->first('attachment', '<p class="error">:message</p>') !!}
</div>

{!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  