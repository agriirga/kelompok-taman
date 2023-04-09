
<div class="row-clearfix">
    {{-- <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('nama_pejabat_mrp') ? 'has-error': '' }} ">
            {!! Form::label('nama_pejabat_mrp', 'Nama Pejabat MRP', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nama_pejabat_mrp', null , ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nama_pejabat_mrp', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('deskripsi_jabatan') ? 'has-error': '' }} ">
            {!! Form::label('deskripsi_jabatan', 'Deskripsi Jabatan', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('deskripsi_jabatan', null , ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('deskripsi_jabatan', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}

    {{-- <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('nomor_agenda') ? 'has-error': '' }} ">
            {!! Form::label('nomor_agenda', 'Nomor Agenda', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nomor_agenda', null , ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nomor_agenda', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}

    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('pejabat_mrp') ? 'has-error': '' }} ">
            {!! Form::label('pejabat_mrp', 'Pejabat MRP ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::select ('pejabat_mrp',$list_pejabat->pluck('nama_pejabat','id')->all(),
                    null,[
                        'class' => 'js-selectize',
                        'placeholder' => 'Pilih Pejabat',
                    ]) 
                !!}  
            </div>
            {!! $errors->first('pejabat_mrp', '<p class="error">:message</p>') !!}
        </div>
    </div>



    <div class="col-sm-12">
        
        {!! Form::submit ('Simpan',['class'=>'btn btn-danger waves-effect', 'onclick'=> "return confirm('Yakin akan Simpan ?')"]) !!}  
    </div>

    

    
</div>


{{-- {!! Form::submit ('Terbitkan',['class'=>'btn btn-success waves-effect']) !!}   --}}


