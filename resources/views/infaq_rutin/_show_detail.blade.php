

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>
                DATA IR
             </h2>


            <h4>
                PERIODE     : {{$ir->month->nama_bulan . ' - ' . $ir->tahun}}
            </h4>

            <h4>
                NAMA        : {{$ir->user->name }}
            </h4>

            <h4>
                TOTAL       : Rp. {{number_format($ir->jumlah_total,0,'.',',') }}
            </h4>

            <h4>
                STATUS      :{{$ir->status->nama_status}}
            </h4>

        </div>
        <div class="body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>KOMPONEN IR</th>
                        <th>JUMLAH</th>
                        
                    </tr>
                </thead>
                <tbody>
                  
                    
                    @foreach ($ir->detail as $key => $detail)
                        <tr>
                            <td>{{$detail->nama_komponen}}</td>
                            <td>{{number_format($detail->jumlah,0,'.',',')}}</td>
                           
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($ir->status_id == 0)
        <div class="row clearfix">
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
                        {!! Form::open(['url' => route('infaq_rutin.verifikasi',$ir->id),
                            'method' => 'put','files' => 'true' ]) !!}
                            
                            <div class="row">
        
                                <div class="col-sm-12">
                                    <div class="form-group form-float{{ $errors->has('status') ? 'has-error': '' }} ">
                                        {!! Form::label('status', 'Status ', ['class'=>'form-label']) !!}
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
        </div>
    @endif
</div>