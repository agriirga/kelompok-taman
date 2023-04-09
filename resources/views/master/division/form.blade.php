<div class="row">
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('div_code') ? 'has-error': '' }} ">
            {!! Form::label('div_code', 'Division Code', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('div_code', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('div_code', '<p class="error">:message</p>') !!}
        </div>
    </div>

    {{-- <div class="col-sm-2">
        
    </div> --}}

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('div_name') ? 'has-error': '' }} ">
            {!! Form::label('div_name', 'Division Name', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('div_name', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('div_name', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('div_alias') ? 'has-error': '' }} ">
            {!! Form::label('div_alias', 'Identity Number', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('div_alias', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('div_alias', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('parent_id') ? 'has-error': '' }} ">
            {!! Form::label('parent_id', 'E-mail', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('parent_id', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('parent_id', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('head_nip') ? 'has-error': '' }} ">
            {!! Form::label('head_nip', 'Head NIP', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('head_nip', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('head_nip', '<p class="error">:message</p>') !!}
        </div>
    </div>

    {{-- <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('company_name') ? 'has-error': '' }} ">
            {!! Form::label('company_name', 'Company Name', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('company_name', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('company_name', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('user_type_id') ? 'has-error': '' }} ">
            {!! Form::label('user_type_id', 'User Type ', ['class'=>'form-label']) !!}
                {!! Form::select('user_type_id', ['' => '']+App\mUserType::pluck('types_description','id')->all(), null, [ 'class' => 'js-selectize', 'placeholder' => 'Choose User Type' ]) !!}
            {!! $errors->first('user_type_id', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('is_verified') ? 'has-error': '' }} ">
            {!! Form::label('is_verified', 'Verified', ['class'=>'form-label']) !!}
                {!! Form::select('is_verified', ['1' => 'Verifiy', '0' => 'Wait'], null,[ 'class' => 'js-selectize', 'placeholder' => 'Choose Verifiy' ]) !!}
            {!! $errors->first('is_verified', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}
</div>

{{-- <div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
    {!! Form::label('attachment','Document Rapid Test ', ['class'=> 'form-label']) !!}
    {!! Form::file('attachment'); !!}
    {!! $errors->first('attachment', '<p class="error">:message</p>') !!}
</div> --}}

{!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  