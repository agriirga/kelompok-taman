<div class="row-clearfix">
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Keterangan', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('description', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div>

    {{-- <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('status') ? 'has-error': '' }} ">
            {!! Form::label('status', 'Status Review ', ['class'=>'form-label']) !!}
               {!!
                    Form::select('status', ['4' => 'Koreksi', '6' => 'OK'],[
                        'class' => 'js-selectize',
                        'placeholder' => 'Pilih Status Koreksi',
                    ]); 
                !!}  
            {!! $errors->first('', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}
    
   

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('qty_done') ? 'has-error': '' }} ">
            {!! Form::label('qty_done', 'Jumlah Selesai', ['class'=>'form-label']) !!}
            <div class="form-line">
                @if($job_dtl->progress)
                    {!! Form::number('qty_done', $job_dtl->progress->qty_done, ['class'=>'form-control']) !!} 
                @else
                    {!! Form::number('qty_done', null, ['class'=>'form-control']) !!} 
                @endif
            </div>
            {!! $errors->first('qty_done', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group{{ $errors->has('lampiran_pekerjaan') ? 'has-error' : '' }}">
            {!! Form::label('lampiran_pekerjaan','Lampiran Pekerjaan', ['class'=> 'col-md-4 control-label']) !!}
            <div class="col-md-5">
            {!! Form::file('lampiran_pekerjaan' ,['accept'=>"application/pdf"]) !!} 
            {!! $errors-> first('lampiran_pekerjaan', '<p class="help-block">:message</p>') !!}
            </div>
        </div>
    </div>

    

    
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('duration') ? 'has-error': '' }} ">
            {!! Form::submit ('Submit Pekerjaan',['class'=>'btn btn-primary waves-effect',
                'onclick'=>"return confirm('Apakah anda yakin akan Submit Pekerjaan ?')"]) !!}  
        </div>
    </div>
</div>



