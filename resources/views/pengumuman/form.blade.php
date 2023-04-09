<div class="col-lg-12 col-m-12 ">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group form-float{{ $errors->has('judul') ? 'has-error': '' }} ">
                {!! Form::label('judul', 'Judul ', ['class'=>'form-label']) !!}
                <div class="form-line">
                    {!! Form::text('judul', null, ['class'=>'form-control']) !!} 
                </div>
                {!! $errors->first('judul', '<p class="error">:message</p>') !!}
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group form-float{{ $errors->has('pengumuman') ? 'has-error': '' }} ">
                {!! Form::label('pengumuman', 'Pengumuman ', ['class'=>'form-label']) !!}
                <div class="form-line">
                    {!! Form::textarea('pengumuman', null, ['class'=>'form-control']) !!} 
                </div>
                {!! $errors->first('pengumuman', '<p class="error">:message</p>') !!}
            </div>
        </div>
    </div>

    <div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
        {!! Form::label('attachment','Lampiran Pengumuman', ['class'=> 'form-label']) !!}
        {!! Form::file('attachment[]', ['multiple' => 'multiple']); !!}
        {!! $errors-> first('attachment.*', '<p class= "help-block" >:message</p>') !!}
    </div>

    {!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!} 
</div>



{{-- <div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
    {!! Form::label('attachment','Lampiran Pengumuman', ['class'=> 'form-label']) !!}
    {!! Form::file('attachment[]', ['multiple' => 'multiple']); !!}
    {!! $errors-> first('attachment.*', '<p class= "help-block" >:message</p>') !!}
</div> --}}

 