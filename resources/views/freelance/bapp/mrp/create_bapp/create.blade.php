


<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Data Review Pekerjaan</h2>
        </div>
        <div class="body">

            <div class="row">
                <div class="col-md-3">
                    <p>Deskripsi Item Pekerjaan:</p>
                </div>
                <div class="col-md-9">
                    <p> : {!! $create_item_job->job_dtl->description !!}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p>Jumlah Dibutuhkan</p>
                </div>
                <div class="col-md-9">
                    
                    <p>: {{$create_item_job->job_dtl->quantity}}</p>
                </div>
            </div>

            
            <div class="row">
                <div class="col-md-3">
                    <p>Nilai Satuan (Rupiah)</p>
                </div>
                <div class="col-md-9">
                    
                    <p>: {{$create_item_job->job_dtl->value}}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p>Nilai Total (Rupiah)</p>
                </div>
                <div class="col-md-9">
                    
                    <p>: {{$create_item_job->job_dtl->total_value}}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p><b>Lampiran Pekerjaan</b></p>
                </div>
                <div class="col-md-9">
                    <p> : <a href="{{ route('freelance_job.download_file', $create_item_job->job_dtl->progress->attachment_id) }}" > Download Lampiran Pekerjaan</a></p>
           
                </div>
                
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p><b>Tanggal Review</b></p>
                </div>
                <div class="col-md-9">
                    <p>: {{$create_item_job->created_at}}</p>
                </div>
                
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p><b>Jumlah OK</b></p>
                </div>
                <div class="col-md-9">
                    <p>: {{$create_item_job->qty_ok}}</p>
                </div>
                
            </div>

           
        </div>
    </div>
</div>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Form Penerbitan BAPP</h2>
        </div>
        <div class="body">

            <div class="row">
                {!! Form::open(['url' => route('mrp.store_bapp',[$create_item_job->id]),
                    'method' => 'post','files' => 'true']) !!}
                    @include('freelance.bapp.mrp.create_bapp._form')
                {!! Form::close() !!}

            </div>
        </div>
    </div>
</div>