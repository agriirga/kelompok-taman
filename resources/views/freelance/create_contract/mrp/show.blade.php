
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Data Kontrak</h2>
        </div>
        <div class="body">

            <div class="row">
                <div class="col-md-3">
                    <p>Freelancer Terpilih:</p>
                </div>
                <div class="col-md-9">
                    <p> : {!! $job_deal->user->name . ' / '. $job_deal->user->email !!}</p>
                </div>
            </div>
        
            <div class="row">
                <div class="col-md-3">
                    <p>Tanggal Mulai</p>
                </div>
                <div class="col-md-4">
                    <p> : {{ $job_deal->start_date }}</p>
                </div>

                <div class="col-md-2">
                    <a class="btn btn-primary" href="{{ route('mrp_kontrak.edit_contract',$job_deal->job_id) }}" role="button">
                        <i class="material-icons">library_books</i>
                        <span>Ubah </span>
                    </a>
                </div>
            </div>
        
            <div class="row">
                <div class="col-md-3">
                    <p>Tanggal Selesai</p>
                </div>
                <div class="col-md-9">
                    <p> : {{ ($job_deal->finish_date) }}</p>
                </div>
            </div>
        
            <div class="row">
                <div class="col-md-3">
                    <p>File Kontrak</p>
                </div>
                @if($job_deal->contract_attachment_id)
                    <div class="col-md-9">
                        <p> : <a href="{{ route('freelance_job.download_file', $job_deal->contract_attachment_id) }}" > Download Kontrak </a></p>
                    </div>
                @else 
                    <div class="col-md-9">
                        <p> : - </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

