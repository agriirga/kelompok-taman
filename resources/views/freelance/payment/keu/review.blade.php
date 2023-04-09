<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2> Data Pekerjaan Terselesaikan</h2>
            {{-- <ol class="breadcrumb">
                <li>
                    <a href="{{ route('freelance_job.index') }}">
                        <i class="material-icons">library_books</i> Daftar Pekerjaan
                    </a>
                </li>
                <li class="active">
                    <i class="material-icons">library_books</i> Detail Pekerjaan
                </li>
            </ol> --}}
        </div>
        <div class="body">

            <div class="row">
                <div class="col-md-3">
                    <p>Deskripsi</p>
                </div>
                <div class="col-md-9">
                    
                    <p>: {{$job_dtl->description}}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p>Jumlah Dibutuhkan</p>
                </div>
                <div class="col-md-9">
                    
                    <p>: {{$job_dtl->quantity}}</p>
                </div>
            </div>

            
            <div class="row">
                <div class="col-md-3">
                    <p>Nilai Satuan (Rupiah)</p>
                </div>
                <div class="col-md-9">
                    
                    <p>: {{$job_dtl->value}}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p>Nilai Total (Rupiah)</p>
                </div>
                <div class="col-md-9">
                    
                    <p>: {{$job_dtl->total_value}}</p>
                </div>
            </div>

           

            <div class="row">
                <div class="col-md-3">
                    <p><b>BAPP</b></p>
                </div>
                <div class="col-md-9">
                    <p> : <a href="{{ route('mrp.show_bapp', $job_done->id) }}" > Download BAPP</a></p>
           
                   
                </div>
                
            </div>

            
            {{-- <div class="row">
                <div class="col-md-3">
                    <p><b>Jumlah Diselesaikan</b></p>
                </div>
                <div class="col-md-9">
                    
                    <p>: <b>{{$job_dtl->progress->qty_done}}</b></p>
                </div>
                
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p><b>Lampiran Pekerjaan</b></p>
                </div>
                <div class="col-md-9">
                    <p> : <a href="{{ route('freelance_job.download_file', $job_dtl->progress->attachment_id) }}" > Download Lampiran Pekerjaan</a></p>
           
                   
                </div>
                
            </div>

            @if($job_dtl->progress)
                <div class="row">
                    <div class="col-md-3">
                        <p><b>Catatan  pekerjaan</b></p>
                    </div>
                    <div class="col-md-9">
                        @if($job_dtl->progress)
                        <p>: {!! $job_dtl->progress->description !!}</p>
                        @else 
                            <p>:</p>
                        @endif
                    </div>
                    
                </div>
            @endif --}}

            

            {{-- <div class="row">
                
                {!! Form::open(['url' => route('user_inka.store_review', $job_dtl->id),
                            'method' => 'post','files' => 'true']) !!} 
                    @include('freelance.review_job.user_inka._form_store')
                {!! Form::close() !!}
            </div> --}}
        </div>
    </div>
</div>