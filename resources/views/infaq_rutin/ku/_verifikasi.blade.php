@if($ir->status_id == 0)
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>Verifikasi IR</h2>
                    <h4>
                        PERIODE     : {{$ir->month->nama_bulan . ' - ' . $ir->tahun}}
                    </h4>
        
                    <h4>
                        NAMA        : {{$ir->user->name }}
                    </h4>
        
                    <h4>
                        TOTAL       : Rp. {{number_format($ir->jumlah_total,0,'.',',') }}
                    </h4>
        
            </div>
            <div class="body">
                {!! Form::open(['url' => route('ku_verifikasi.update',$ir->id),
                    'method' => 'put','files' => 'true' ]) !!}
                    
                    <div class="row">

                        <div class="col-sm-4">
                            <div class="form-group form-float{{ $errors->has('bulan') ? 'has-error': '' }} ">
                                {!! Form::label('bulan', 'Bulan Verifikasi ', ['class'=>'form-label']) !!}
                                <div class="form-line">
                                    {!! Form::select ('bulan', $bulan->pluck('nama_bulan','id'),null,[
                                        'class' => 'js-selectize',
                                        'placeholder' => 'Pilih Bulan',
                                        ]) 
                                    !!}  
                                </div>
                                {!! $errors->first('bulan', '<p class="error">:message</p>') !!}
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group form-float{{ $errors->has('tahun') ? 'has-error': '' }} ">
                                {!! Form::label('tahun', 'Tahun Verifikasi ', ['class'=>'form-label']) !!}
                                <div class="form-line">
                                    {!! Form::select ('tahun',$tahun,null,   
                                        [
                                        'class' => 'js-selectize',
                                        'placeholder' => 'Pilih Tahun',
                                        ]) 
                                    !!}  
                                </div>
                                {!! $errors->first('tahun', '<p class="error">:message</p>') !!}
                            </div>
                        </div>
                        
                        <div class="col-sm-4">
                            <div class="form-group form-float{{ $errors->has('status') ? 'has-error': '' }} ">
                                {!! Form::label('status', 'Status Verifikasi', ['class'=>'form-label']) !!}
                                <div class="form-line">
                                    {!! Form::select ('status', 
                                        App\mStatusIr::where('id','<>',0)->get()->pluck('nama_status','id'),null,
                                        [
                                            'class' => 'js-selectize',
                                            'placeholder' => 'Pilih Status',
                                        ]) 
                                    !!}  
                                </div>
                                {!! $errors->first('status', '<p class="error">:message</p>') !!}
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-float{{ $errors->has('bulan') ? 'has-error': '' }} ">
                            
                            
                                {!! Form::submit ('Simpan',['class'=>'btn btn-primary waves-effect']) !!}
                        
                            </div>
                        </div>
                    </div>
                    
                    
                {!! Form::close() !!}
            </div>
        </div>
    </div>
   
@endif