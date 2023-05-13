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

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('ir') ? 'has-error': '' }} ">
            {!! Form::label('ir', 'IR (%) ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_ir', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('ir', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('ir', '<p class="error">:message</p>') !!}

        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('seperempat_ir') ? 'has-error': '' }} ">
            {!! Form::label('seperempat_ir', '1/4 % Pemb. Masjid Daerah', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_seperempat_ir', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('seperempat_ir', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('seperempat_ir', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('jimpitan') ? 'has-error': '' }} ">
            {!! Form::label('jimpitan', 'Jimpitan', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_jimpitan', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jimpitan', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jimpitan', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('siar2_sdit') ? 'has-error': '' }} ">
            {!! Form::label('siar2_sdit', 'Siar-Siar SDIT', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_siar2_sdit', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                
                {!! Form::hidden('siar2_sdit', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('siar2_sdit', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('anak_yatim') ? 'has-error': '' }} ">
            @if($jatah->nilai_anak_yatim)
                {!! Form::label('anak_yatim', 'Anak Yatim (' .  $jatah->nilai_anak_yatim .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('anak_yatim', 'Anak Yatim ', ['class'=>'form-label']) !!}
            
            @endif
            <div class="form-line">
                {!! Form::text('display_anak_yatim', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('anak_yatim', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('anak_yatim', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('dhuafa') ? 'has-error': '' }} ">
            @if($jatah->nilai_dhuafa)
                {!! Form::label('dhuafa', 'Dhuafa (' .  $jatah->nilai_dhuafa .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('dhuafa', 'Dhuafa ', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_dhuafa', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('dhuafa', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('dhuafa', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('ppg') ? 'has-error': '' }} ">
            @if($jatah->nilai_ppg)
                {!! Form::label('ppg', 'PPG (' .  $jatah->nilai_ppg .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('ppg', 'PPG', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_ppg', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('ppg', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('ppg', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('bata_merah') ? 'has-error': '' }} ">
            @if($jatah->nilai_bata_merah)
                {!! Form::label('bata_merah', 'Bata Merah (' .$jatah->nilai_bata_merah .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('bata_merah', 'Bata Merah', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_bata_merah', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('bata_merah', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('bata_merah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('beras_pondok') ? 'has-error': '' }} ">
            @if($jatah->nilai_beras_pondok)
                {!! Form::label('beras_pondok', 'Beras Pondok (' .  $jatah->nilai_beras_pondok .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('beras_pondok', 'Beras Pondok', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_beras_pondok', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('beras_pondok', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('beras_pondok', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('sodaqoh_daerah_desa_kelompok') ? 'has-error': '' }} ">
            @if($jatah->nilai_beras_pondok)
                {!! Form::label('sodaqoh_daerah_desa_kelompok', 'Sodaqoh Kegiatan (' .  $jatah->nilai_sodaqoh_kegiatan .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('sodaqoh_daerah_desa_kelompok', 'Sodaqoh Kegiatan', ['class'=>'form-label']) !!}
            
            @endif
            <div class="form-line">
                {!! Form::text('display_sodaqoh_daerah_desa_kelompok', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
               
                {!! Form::hidden('sodaqoh_daerah_desa_kelompok', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('sodaqoh_daerah_desa_kelompok', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('infaq_daerah') ? 'has-error': '' }} ">
            {!! Form::label('infaq_daerah', 'Infaq Daerah', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_infaq_daerah', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('infaq_daerah', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('infaq_daerah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('infaq_desa') ? 'has-error': '' }} ">
            {!! Form::label('infaq_desa', 'Infaq Desa' , ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_infaq_desa', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('infaq_desa', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('infaq_desa', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('infaq_kelompok') ? 'has-error': '' }} ">
            {!! Form::label('infaq_kelompok', 'Infaq Kelompok', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_infaq_kelompok', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('infaq_kelompok', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('infaq_kelompok', '<p class="error">:message</p>') !!}
        </div>
    </div>


    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('jatah_daerah') ? 'has-error': '' }} ">
            @if($jatah->nilai_jatah_daerah)
                {!! Form::label('jatah_daerah', 'Jatah Daerah (' .  $jatah->nilai_jatah_daerah .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('jatah_daerah', 'Jatah Daerah ', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_jatah_daerah', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jatah_daerah', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jatah_daerah', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('dpp_ldii_jatim') ? 'has-error': '' }} ">
            @if($jatah->nilai_dpd_ldii_jatim)
                {!! Form::label('dpp_ldii_jatim', 'DPP LDII Jatim (' .   $jatah->nilai_dpd_ldii_jatim .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('dpp_ldii_jatim', 'DPP LDII Jatim', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_dpp_ldii_jatim', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('dpp_ldii_jatim', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('dpp_ldii_jatim', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('sepeda_motor') ? 'has-error': '' }} ">
            @if($jatah->nilai_sepeda_motor)
                {!! Form::label('sepeda_motor', 'Sepeda Motor ('.  $jatah->nilai_sepeda_motor .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('sepeda_motor', 'Sepeda Motor', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_sepeda_motor', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('sepeda_motor', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('sepeda_motor', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('jatah_desa') ? 'has-error': '' }} ">
            @if($jatah->nilai_jatah_desa)
                {!! Form::label('jatah_desa', 'Jatah Desa ('.  $jatah->nilai_jatah_desa .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('sepeda_motor', 'Jatah Desa', ['class'=>'form-label']) !!}
            @endif

            <div class="form-line">
                {!! Form::text('display_jatah_desa', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jatah_desa', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jatah_desa', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <!-- <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('thr') ? 'has-error': '' }} ">
            {!! Form::label('thr', 'THR', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_thr', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('thr', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('thr', '<p class="error">:message</p>') !!}
        </div>
    </div> -->

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('jatah_dapur') ? 'has-error': '' }} ">
            @if($jatah->nilai_jatah_dapur)
                {!! Form::label('jatah_dapur', 'Jatah Dapur & CKM (' .  $jatah->nilai_jatah_dapur .')', ['class'=>'form-label']) !!}
            @else
                {!! Form::label('jatah_dapur', 'Jatah Dapur & CKM ', ['class'=>'form-label']) !!}
            @endif
            
            <div class="form-line">
                {!! Form::text('display_jatah_dapur', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('jatah_dapur', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('jatah_dapur', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <!-- <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('nuansa') ? 'has-error': '' }} ">
            {!! Form::label('nuansa', 'Nuansa', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('display_nuansa', null, ['class'=>'form-control','oninput' => 'getChange(this)']) !!} 
                {!! Form::hidden('nuansa', 0, ['class'=>'form-control','onchange' => 'calculateSum()']) !!} 
            </div>
            {!! $errors->first('nuansa', '<p class="error">:message</p>') !!}
        </div>
    </div> -->

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('total_amount') ? 'has-error': '' }} ">
            {!! Form::label('total_amount', 'Jumlah Total', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('total_amount', null, ['id' => 'total_amount','readonly' => 'readonly','class'=>'form-control']) !!} 
            </div>
        </div>
    </div>


</div>

{!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}  


