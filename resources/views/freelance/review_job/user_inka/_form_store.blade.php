<div class="row-clearfix">
    
    {{-- @include('freelance.review_job.user_inka._form_submit') --}}

    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Deskripsi Review', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('description', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div>

    

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('qty_ok') ? 'has-error': '' }} ">
            {!! Form::label('qty_ok', 'Jumlah OK', ['class'=>'form-label']) !!}
            <div class="form-line">
                @if($job_dtl->review)
                    {!! Form::number('qty_ok', $job_dtl->review->qty_ok, ['class'=>'form-control']) !!} 
                @else
                    {!! Form::number('qty_ok', null, ['class'=>'form-control']) !!} 
                @endif
            </div>
            {!! $errors->first('qty_ok', '<p class="error">:message</p>') !!}
        </div>
    </div>

    
    {{-- <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('qty_nok') ? 'has-error': '' }} ">
            {!! Form::label('qty_nok', 'Jumlah NOK', ['class'=>'form-label']) !!}
            <div class="form-line">
                @if($job_dtl->review)
                    {!! Form::number('qty_nok', $job_dtl->review->qty_ok, ['class'=>'form-control']) !!} 
                @else
                    {!! Form::number('qty_nok', null, ['class'=>'form-control']) !!} 
                @endif
            </div>
            {!! $errors->first('qty_nok', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('status') ? 'has-error': '' }} ">
            {{-- <br> --}}
            <br>
            {!! Form::label('status', 'Status Review ', ['class'=>'form-label']) !!}
            {{-- <div class="form-line"> --}}
                {!!
                    Form::select('status', ['-1' => 'Koreksi', '1' => 'OK'],[
                        'class' => 'js-selectize',
                        'placeholder' => 'Pilih Status Koreksi',
                    ]); 
                !!}  
            {{-- </div> --}}
            {!! $errors->first('', '<p class="error">:message</p>') !!}
        </div>
    </div>
   

    
    <div class="col-sm-3">
        <br>
            {{-- <br> --}}
        <div class="form-group form-float{{ $errors->has('duration') ? 'has-error': '' }} ">
            {!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  
        </div>
    </div>
</div>



