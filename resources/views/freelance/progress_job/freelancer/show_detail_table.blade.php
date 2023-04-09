<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Form Progress Detail Pekerjaan</h2>
        </div>
        <div class="body">
           
            @if($job_dtl)
        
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
                        <p>Jumlah Diselesaikan</p>
                    </div>
                    <div class="col-md-9">
                        @if($job_dtl->progress)
                           <p>: {{$job_dtl->progress->qty_done}}</p>
                        @else 
                            <p>:</p>
                        @endif
                    </div>
                    
                </div>

                @if($job_dtl->review)
                    <div class="row">
                        <div class="col-md-3">
                            <p><b>Catatan review pekerjaan</b></p>
                        </div>
                        <div class="col-md-9">
                            @if($job_dtl->review)
                            <p>: {!! $job_dtl->review->review_desc !!}</p>
                            @else 
                                <p>:</p>
                            @endif
                        </div>
                        
                    </div>
                @endif

                <div class="row">
                    {!! Form::open(['url' => route('freelancer.store_progress',$job_dtl->id),
                        'method' => 'post','files' => 'true']) !!}
                        @include('freelance.progress_job.freelancer._form_submit')
                    {!! Form::close() !!}
                </div>

                


            @else
                {{-- List Table --}}
                <div class="row">
                    <table class="table table-bordered table-condensed table-striped">
                        <thead>
                            <tr>
                                @role('freelance')
                                    @if($job->job_status_id == 4)
                                        <th> </th>
                                    @endif

                                    @if($job->job_status_id == 4)
                                        <th> Status </th>
                                    @endif
                                @endrole
    
    
                                <th> Deskripsi</th>
                                <th> Nilai Satuan (Rupiah) </th>
                                <th> Qty</th>
                                <th> Nilai Total (Rupiah) </th>
                                @if($job->job_status_id == 4)
                                    <th> Qty (Progress)</th>
                                @endif
                                
                            </tr>
                        </thead>
                            
                        <tbody>
                            @foreach($job_detail as $row)
                                <tr>
                                    {{-- @if() --}}
                                    @role('freelance')
                                        @if($job->job_status_id == 4)
                                            @if(is_null($row->progress))
                                                <td>
                                                    <a href="{{ route('freelancer.progress_job', $row->id) }}" >
                                                    <i class="material-icons">assignments</i>
                                                    </a>
                                                </td>
                                            @elseif($row->progress->status == 0 || $row->progress->status == -1 )
                                                <td>
                                                    <a href="{{ route('freelancer.progress_job', $row->id) }}" >
                                                    <i class="material-icons">assignments</i>
                                                    </a>
                                                </td>
                                            @else
                                                <td>
                                                    OK
                                                </td>
                                            @endif
                                                
                                            
                                        @endif

                                        @if($job->job_status_id == 4)
                                            @if(is_null($row->progress))
                                                <td>
                                                    -
                                                </td>
                                            @elseif($row->progress->status == 0 )
                                                <td>
                                                    SUBMIT
                                                </td>
                                            @elseif($row->progress->status == -1 )
                                                <td>
                                                    REVISI
                                                </td>
                                            @else
                                                <td>
                                                    OK
                                                </td>
                                            @endif
                                                
                                            
                                        @endif
                                        
                                    @endrole
    
                                    <td>{{$row->description}}</td>                                
                                    <td>{{$row->value}}</td>
                                    <td><b>{{$row->quantity}}</b></td>
                                    <td>{{$row->total_value}}</td>

                                    @if($row->progress)
                                        <td><b>{{$row->progress->qty_done}}</b></td>
                                    @else
                                        <td>-</td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- @if($job->user_review_note)
                    @if($job->user_review_note->status == 0)
                    <div class="row">
                        <div class="col-md-3">
                            <p>Review User</p>
                        </div>
                        <div class="col-md-9">
                            
                            <p>: {!! $job->user_review_note->review_notes !!}</p>
                        </div>
                    </div>
                    @endif
                @endif --}}
                {{-- @if($job->job_status_id == 4)
                    <div class="row">
                        {!! Form::open(['url' => route('freelancer.submit_job', $job->id),
                            'method' => 'post','files' => 'true']) !!} 
                            @include('freelance.progress_job.freelancer._form_submit')
                        {!! Form::close() !!}
                    </div>
                @endif --}}
            @endif
           
            {{-- @role('mrp')
                @if($job->job_status_id == 1)
                    <div class="row">
                        {!! Form::open(['url' => route('freelance_job.store_detail',$job->id),
                            'method' => 'post','files' => 'true']) !!}
                            @include('freelance.job_detail._form')
                        {!! Form::close() !!}
                    </div>
                @endif
            @endrole --}}

            
            
        </div>
    </div>
</div>