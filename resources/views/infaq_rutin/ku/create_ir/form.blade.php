<div class="row">
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('user_id') ? 'has-error': '' }} ">
            {!! Form::label('user_id', 'Nama Jamaah ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::select ('user_id', App\User::whereNotNull('username')->get()->pluck('name','id'),null,[
                    'class' => 'js-selectize',
                    'placeholder' => 'Pilih Jamaah',
                    ]) 
                !!}  
            </div>
            {!! $errors->first('user_id', '<p class="error">:message</p>') !!}
        </div>
    </div>    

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

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('ir') ? 'has-error': '' }} ">
            {!! Form::label('ir', 'IR (%) ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_ir', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('ir', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('ir', '<p class="error">:message</p>') !!}

        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('seperempat_ir') ? 'has-error': '' }} ">
            {!! Form::label('seperempat_ir', '1/4 % Pemb. Masjid Daerah', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_seperempat_ir', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('seperempat_ir', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('seperempat_ir', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('jimpitan') ? 'has-error': '' }} ">
            {!! Form::label('jimpitan', 'Jimpitan', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_jimpitan', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jimpitan', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jimpitan', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('siar2_sdit') ? 'has-error': '' }} ">
            {!! Form::label('siar2_sdit', 'Siar-Siar SDIT', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_siar2_sdit', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                
                {!! Form::hidden('siar2_sdit', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('siar2_sdit', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('organisasi') ? 'has-error': '' }} ">
            {!! Form::label('organisasi', 'Organisasi ', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_organisasi', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('organisasi', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('organisasi', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('dhuafa') ? 'has-error': '' }} ">
                {!! Form::label('dhuafa', 'Dhuafa ', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_dhuafa', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('dhuafa', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('dhuafa', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('pembinaan_generus') ? 'has-error': '' }} ">
               {!! Form::label('pembinaan_generus', 'Pembinaan Generus', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_pembinaan_generus', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('pembinaan_generus', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('pembinaan_generus', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('bata_merah') ? 'has-error': '' }} ">
               {!! Form::label('bata_merah', 'Bata Merah', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_bata_merah', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('bata_merah', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('bata_merah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('beras_pondok') ? 'has-error': '' }} ">
               {!! Form::label('beras_pondok', 'Beras Pondok', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_beras_pondok', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('beras_pondok', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('beras_pondok', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('sodaqoh_kegiatan') ? 'has-error': '' }} ">
               {!! Form::label('sodaqoh_kegiatan', 'Sodaqoh Kegiatan', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_sodaqoh_kegiatan', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('sodaqoh_kegiatan', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('sodaqoh_kegiatan', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('ckm') ? 'has-error': '' }} ">
                {!! Form::label('ckm', 'CKM ', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_ckm', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('ckm', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('ckm', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('peramutan_masjid') ? 'has-error': '' }} ">
                {!! Form::label('peramutan_masjid', 'Peramutan Masjid ', ['class'=>'form-label']) !!}
             
            <div class="form-line">
                {!! Form::text('display_peramutan_masjid', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('peramutan_masjid', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('peramutan_masjid', '<p class="error">:message</p>') !!}
        </div>
    </div>

    
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('infaq_daerah') ? 'has-error': '' }} ">
            {!! Form::label('infaq_daerah', 'Infaq Daerah', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_infaq_daerah', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('infaq_daerah', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('infaq_daerah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('infaq_desa') ? 'has-error': '' }} ">
            {!! Form::label('infaq_desa', 'Infaq Desa' , ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_infaq_desa', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('infaq_desa', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('infaq_desa', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('jariyah_daerah') ? 'has-error': '' }} ">
            
            {!! Form::label('jariyah_daerah', 'Jariyah Daerah ', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_jariyah_daerah', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jariyah_daerah', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jariyah_daerah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('jariyah_desa') ? 'has-error': '' }} ">
            
            {!! Form::label('jariyah_desa', 'Jariyah Desa ', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_jariyah_desa', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jariyah_desa', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jariyah_desa', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('jariyah_kelompok') ? 'has-error': '' }} ">
            
            {!! Form::label('jariyah_kelompok', 'Jariyah Kelompok ', ['class'=>'form-label']) !!}
            
            <div class="form-line">
                {!! Form::text('display_jariyah_kelompok', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jariyah_kelompok', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jariyah_kelompok', '<p class="error">:message</p>') !!}
        </div>
    </div>
   
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('total_amount') ? 'has-error': '' }} ">
            {!! Form::label('total_amount', 'Jumlah Total', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('total_amount', null, ['id' => 'total_amount','readonly' => 'readonly','class'=>'form-control']) !!} 
            </div>
        </div>
    </div>


</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  

{{-- {!! Form::submit ('Submit',['class'=>'btn btn-primary waves-effect', 'id'=> 'submit']) !!}   --}}

