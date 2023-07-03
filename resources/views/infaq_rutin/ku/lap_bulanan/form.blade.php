<div class="row">
    
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('bulan') ? 'has-error': '' }} ">
            {!! Form::label('bulan', 'Bulan ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::select ('bulan', App\mBulan::get()->pluck('nama_bulan','id'),null,[
                    'class' => 'js-selectize',
                    'placeholder' => 'Pilih Bulan',
                    ]) 
                !!}  
            </div>
            {!! $errors->first('bulan', '<p class="error">:message</p>') !!}
        </div>
    </div>



    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('tahun') ? 'has-error': '' }} ">
            {!! Form::label('tahun', 'Tahun ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::select ('tahun', $tahun, null,[
                    'class' => 'js-selectize',
                    'placeholder' => 'Pilih Tahun',
                    ]) 
                !!}  
            </div>
            {!! $errors->first('tahun', '<p class="error">:message</p>') !!}
        </div>
    </div>


</div>

{!! Form::submit ('Generate',['class'=>'btn btn-primary waves-effect']) !!}  

{{-- {!! Form::submit ('Submit',['class'=>'btn btn-primary waves-effect', 'id'=> 'submit']) !!}   --}}

