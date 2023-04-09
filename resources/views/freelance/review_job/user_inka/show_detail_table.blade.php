<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Data Detail Pekerjaan</h2>
        </div>
        <div class="body">
            {{-- @if($job->job_upload)
                <div class="row">
                    <div class="col-md-3">
                        <p>Keterangan</p>
                    </div>
                    <div class="col-md-9">
                        <p> : {!! $job->job_upload->description !!}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <p>Lampiran Pekerjaan</p>
                    </div>
                    <div class="col-md-9">
                        
                        <p> : <a href="{{ route('freelance_job.download_file', $job->job_upload->attachment_id) }}" > Download Lampiran Pekerjaan</a></p>
                    </div>
                </div>
            @endif --}}

            <div class="row">
                <table class="table table-bordered table-condensed table-striped">
                    <thead>
                        <tr>
                            @role('user_inka')
                                @if($job->job_status_id == 4)
                                    <th> </th>
                                @endif

                                @if($job->job_status_id == 4)
                                    <th> STATUS</th>
                                @endif
                            @endrole

                            {{-- @role('mrp')
                                @if($job->job_status_id == 1)
                                    <th> </th>
                                @endif
                            @endrole --}}

                            <th> Deskripsi </th>
                            <th> Nilai Satuan (Rupiah) </th>
                            <th> Qty</th>
                            {{-- <th> Nilai Total (Rupiah) </th> --}}
                            <th> QTY (submit)</th>
                            <th> QTY OK</th>
                            
                        </tr>
                    </thead>
                        
                    <tbody>
                        @foreach($job_detail as $row)
                            <tr>
                                {{-- @if() --}}
                                @role('user_inka')
                                    {{-- @if($job->job_status_id == 4)
                                        <td>
                                            <a href="{{ route('freelancer.review_job', $row->id) }}" >
                                            <i class="material-icons">done</i>
                                            </a>
                                        </td> --}}
                                    @if($row->progress)
                                        @if($row->progress->status == 0)
                                            <td style="text-align : center">
                                                <a href="{{ route('freelancer.review_job', $row->id) }}" >
                                                <button class="btn btn-success btn-circle" type="button"><i class="material-icons">done</i></button>
                                                </a>
                                            </td>
                                        @elseif($row->progress->status == 1 )
                                            <td>
                                                
                                            </td>
                                        @elseif($row->progress->status == -1 )
                                            <td>
                                            
                                            </td>
                                        
                                        @endif
                                    @else
                                        <td></td>
                                    @endif


                                    @if($row->progress)
                                        @if($row->progress->status == 0)
                                            <td>
                                                REVIEW
                                            </td>
                                        @elseif($row->progress->status == 1 )
                                            <td>
                                                OK
                                            </td>
                                        @elseif($row->progress->status == -1 )
                                            <td>
                                                REVISI
                                            </td>
                                        
                                        @endif
                                    @else
                                        <td>-</td>
                                    @endif
                                @endrole

                                {{-- @role('mrp')
                                    @if($job->job_status_id == 1)
                                        <td>
                                            <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('freelance_job.delete_dtl', $row->id) }}" >
                                            <i class="material-icons">delete</i>
                                            </a>
                                        </td>
                                    @endif
                                @endrole --}}

                                <td>{{$row->description}}</td>
                                
                                <td>{{$row->value}}</td>
                                
                                <td>{{$row->quantity}}</td>                                
                                {{-- <td>{{$row->total_value}}</td> --}}
                                
                                @if($row->progress)
                                    <td>{{$row->progress->qty_done}}</td>
                                @else
                                    <td></td>
                                
                                @endif

                                @if($row->review)
                                    <td>{{$row->review->qty_ok}}</td>
                                @else
                                    <td></td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- <div class="card">
        <div class="header">
            <h2>Review Pekerjaan</h2>
        </div>
        <div class="body">
           
            @role('user_inka')
                @if($job->job_status_id == 5)
                    <div class="row">
                        {!! Form::open(['url' => route('user_inka.submit_review',$job->id),
                            'method' => 'post','files' => 'true']) !!}
                            @include('freelance.review_job.user_inka._form_submit')
                        {!! Form::close() !!}
                    </div>
                @endif
            @endrole
        </div>
    </div> --}}
</div>