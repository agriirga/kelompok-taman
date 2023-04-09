
<div class="row">
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('description') ? 'has-error': '' }} ">
            {!! Form::label('description', 'Catatan Keterangan Draft Pekerjaan', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::textarea('description', null , ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('description', '<p class="error">:message</p>') !!}
        </div>
    </div>
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('status') ? 'has-error': '' }} ">
            {!! Form::label('status', 'Status Koreksi ', ['class'=>'form-label']) !!}
            {{-- <div class="form-line"> --}}
                {!!
                    Form::select('status', ['0' => 'Koreksi', '2' => 'Setuju'],[
                        'class' => 'js-selectize',
                        'placeholder' => 'Pilih Status Koreksi',
                    ]); 
                !!}  
            {{-- </div> --}}
            {!! $errors->first('', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-danger waves-effect', 'onclick'=> "return confirm('Yakin akan Simpan ?')"]) !!}

{{-- {!! Form::submit ('Terbitkan',['class'=>'btn btn-success waves-effect']) !!}   --}}


