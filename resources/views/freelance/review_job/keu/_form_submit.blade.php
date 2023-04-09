<div class="row-clearfix">
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Deskripsi Review', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('description', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('status') ? 'has-error': '' }} ">
            {!! Form::label('status', 'Status Review ', ['class'=>'form-label']) !!}
            {{-- <div class="form-line"> --}}
                {!!
                    Form::select('status', ['4' => 'Koreksi', '6' => 'OK'],[
                        'class' => 'js-selectize',
                        'placeholder' => 'Pilih Status Koreksi',
                    ]); 
                !!}  
            {{-- </div> --}}
            {!! $errors->first('', '<p class="error">:message</p>') !!}
        </div>
    </div>
    
    {{-- <div class="col-sm-4">
        <div class="form-group{{ $errors->has('lampiran_review') ? 'has-error' : '' }}">
            {!! Form::label('lampiran_review','Lampiran Review', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
            {!! Form::file('lampiran_review' ,['accept'=>"application/pdf"]) !!} 
            {!! $errors-> first('lampiran_review', '<p class="help-block">:message</p>') !!}
            </div>
        </div>
    </div> --}}

    

    {{-- <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('qty') ? 'has-error': '' }} ">
            {!! Form::label('qty', 'Qty', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::number('qty', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('qty', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('value') ? 'has-error': '' }} ">
            {!! Form::label('value', 'Nilai Satuan (Rupiah)', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::number('value', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('value', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}

    

    
    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('duration') ? 'has-error': '' }} ">
            {{-- {!! Form::submit ('Submit Review',['class'=>'btn btn-primary waves-effect']) !!}   --}}
            {!! Form::submit ('Submit Pekerjaan',['class'=>'btn btn-primary waves-effect',
                'onclick'=>"return confirm('Apakah anda yakin akan Submit Pekerjaan ?')"]) !!}  
        </div>
    </div>
</div>



