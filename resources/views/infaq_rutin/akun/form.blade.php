<div class="row">
    

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('username') ? 'has-error': '' }} ">
            {!! Form::label('username', 'Username', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('username', $user->email, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('username', '<p class="error">:message</p>') !!}

        </div>
    </div>

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('password') ? 'has-error': '' }} ">
            {!! Form::label('password', 'Password', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('password', null, ['class'=>'form-control']) !!} 
             </div>
            {!! $errors->first('password', '<p class="error">:message</p>') !!}

        </div>
    </div>

   


</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  


