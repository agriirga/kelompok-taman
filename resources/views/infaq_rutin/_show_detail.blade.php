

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

    
</div>