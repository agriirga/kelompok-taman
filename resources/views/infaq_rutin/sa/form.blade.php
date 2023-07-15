<div class="row">
    
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('template_user_id') ? 'has-error': '' }} ">
            {!! Form::label('template_user_id', 'Template Jatah (mirip dengan jatah JM yang dipilih ) ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::select ('template_user_id', App\User::whereNotNull('username')
                        ->get()->pluck('name','id'),null,[
                        'class' => 'js-selectize',
                        'placeholder' => 'Pilih User Template',
                    ]) 
                !!}  
            </div>
            {!! $errors->first('template_user_id', '<p class="error">:message</p>') !!}
        </div>
    </div>



    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('name') ? 'has-error': '' }} ">
            {!! Form::label('name', 'Nama User Baru', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('name', null, ['class'=>'form-control']) !!} 
            
            </div>
            {!! $errors->first('name', '<p class="error">:message</p>') !!}

        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('seperempat_ir') ? 'has-error': '' }} ">
            {!! Form::label('username', 'Kode Pengguna Baru', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('username', null, ['class'=>'form-control']) !!} 
               
            </div>
            {!! $errors->first('username', '<p class="error">:message</p>') !!}
        </div>
    </div>



</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  

{{-- {!! Form::submit ('Submit',['class'=>'btn btn-primary waves-effect', 'id'=> 'submit']) !!}   --}}

