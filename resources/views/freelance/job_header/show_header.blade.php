    <div class="row">
        <div class="col-md-3">
            <p>Judul Pekerjaan</p>
        </div>
        <div class="col-md-9">
            <p> : {{ ($job->title) }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <p>Deskripsi Pekerjaan</p>
        </div>
        <div class="col-md-9">
            <p> : {{ strip_tags($job->description) }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <p>Keahlian</p>
        </div>
        <div class="col-md-9">
            <p> : {{ ($list_skill) }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <p>Tanggal Permintaan</p>
        </div>
        <div class="col-md-9">
            <p> : {{($job->request_date->format('d-m-Y'))}}</p>
        </div>
    </div>


    <div class="row">
        <div class="col-md-3">
            <p>Durasi (hari)</p>
        </div>
        <div class="col-md-9">
            <p> : {{($job->duration)}}</p>
        </div>
    </div>
    
    {{-- @role('user_inka') --}}
    <div class="row">
        <div class="col-md-3">
            <p>Status Pekerjaan</p>
        </div>
        <div class="col-md-9">
            @if($job->job_status_id <= 0)
                <p> : Drafted </p>
            @elseif($job->job_status_id == 1)
                <p> : Release </p>
            @else
                <p> : Published </p>
            @endif
        </div>
    </div>



    @if($rev_note)
        @role('user_inka')
            <div class="row">
                <div class="col-md-3">
                    <p>Catatan MRP:</p>
                </div>
                <div class="col-md-9">
                        {!! $rev_note !!}    
                </div>
            </div>
        @endrole
    @endif


    {{-- @endrole --}}

    @role('freelance')
        @if(!is_null($user_apply))
            @if($user_apply->user_id == $user->id)
                <div class="row">
                    <div class="col-md-3">
                        <p>Status</p>
                    </div>
                    <div class="col-md-9">
                        <p> : <b>APPLY</b></p>
                    </div>
                </div>
            @endif
        @endif

        @if(!is_null($job_deal))
            <div class="row">
                <div class="col-md-3">
                    <p>Tanggal Mulai </p>
                </div>
                <div class="col-md-9">
                    <p> : {!! Carbon\Carbon::parse($job_deal->start_date)->format('d-m-Y') !!}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <p>Tanggal Akhir </p>
                </div>
                <div class="col-md-9">
                    <p> : {!! Carbon\Carbon::parse($job_deal->finish_date)->format('d-m-Y') !!}</p>
                </div>
            </div>
        @endif
    @endrole

    @role('mrp')
    @if(!is_null($applicant_awarded))
        <div class="row">
            <div class="col-md-3">
                <p>Freelance </p>
            </div>
            <div class="col-md-9">
                    {{-- : {!! $applicant_awarded->user->name !!}   --}}
                    
                    <p> : <a href="{{ route('profil.user_freelance', $applicant_awarded->user->id) }}" target="_blank" >   {!! $applicant_awarded->user->name !!}</a></p>

            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <p>Justifikasi User </p>
            </div>
            <div class="col-md-9">
                    : {!! $applicant_awarded->justi_note !!}  
            </div>
        </div>
    @endif
    <div class="row">
        <div class="col-md-3">
            <p>Lampiran Proposal</p>
        </div>
        <div class="col-md-9">
            
            <p> : <a href="{{ route('freelance_job.download_file', $job->mrp_attachment_id) }}" > Download Proposal</a></p>
        </div>
    </div>
    @endrole

    @role('keu')
    <div class="row">
        <div class="col-md-3">
            <p>Lampiran Proposal</p>
        </div>
        <div class="col-md-9">
            
            <p> : <a href="{{ route('freelance_job.download_file', $job->mrp_attachment_id) }}" > Download Proposal</a></p>
        </div>
    </div>
    @endrole

    @role('user_inka')

        @if(!is_null($applicant_awarded))
            <div class="row">
                <div class="col-md-3">
                    <p>Freelance </p>
                </div>
                <div class="col-md-9">
                        {{-- : {!! $applicant_awarded->user->name !!}   --}}
                        
                        <p> : <a href="{{ route('profil.user_freelance', $applicant_awarded->user->id) }}" target="_blank" >   {!! $applicant_awarded->user->name !!}</a></p>
     
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-md-3">
                <p>Lampiran Proposal</p>
            </div>
            <div class="col-md-9">
                @if($job->mrp_attachment_id)
                    <p> : <a href="{{ route('freelance_job.download_file', $job->mrp_attachment_id) }}" > Download Proposal</a></p>
                @else
                    <p> : </p>
                @endif
            </div>
        </div>
    @endrole

    <div class="row">
        <div class="col-md-3">
            <p>Lampiran Deskripsi Pekerjaan</p>
        </div>
        <div class="col-md-9">
            @if($job->job_attachment_id)
                <p> : <a href="{{ route('freelance_job.download_file', $job->job_attachment_id) }}"  > Download Deskripsi Pekerjaan</a></p>
            @else
                <p>:</p>
            @endif
        </div>
    </div>