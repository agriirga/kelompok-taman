<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Data Detail Pekerjaan</h2>
        </div>
        <div class="body">
            @role('user_inka')
                @if($job->job_status_id <= 0)
                    <div class="row">
                        {!! Form::open(['url' => route('freelance_job.store_detail',$job->id),
                            'method' => 'post','files' => 'true']) !!}
                            @include('freelance.job_detail._form')
                        {!! Form::close() !!}
                    </div>
                @endif
            @endrole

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

            
            <div class="row">
                <table class="table table-bordered table-condensed table-striped">
                    <thead>
                        <tr>
                            @role('user_inka')
                                @if($job->job_status_id <= 0)
                                    <th> </th>
                                @endif
                            @endrole

                            {{-- @role('mrp')
                                @if($job->job_status_id == 1)
                                    <th> </th>
                                @endif
                            @endrole --}}

                            <th> Deskripsi </th>
                            <th> Nilai Satuan (Rupiah) </th>
                            <th> Qty Requirements</th>
                            <th> Qty OK </th>
                            <th> Nilai Total (Rupiah) </th>
                            <th> Nomor BAPP </th>
                        </tr>
                    </thead>
                        
                    <tbody>
                        @foreach($job_detail as $row)
                            <tr>
                                {{-- @if() --}}
                                @role('user_inka')
                                    @if($job->job_status_id <= 0)
                                        <td style="text-align : center">
                                            <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('freelance_job.delete_dtl', $row->id) }}" >
                                                <button class="btn btn-danger btn-circle" type="button"><i class="material-icons">delete</i></button>
                                            </a>
                                        </td>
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

                                @if(!is_null($row->progress))
                                    <td>{{$row->progress->qty_done}}</td>
                                @else
                                    <td> - </td>
                                @endif
                                
                                <td>{{$row->total_value}}</td>

                                @if(!is_null($row->job_done))
                                    <td>{{$row->job_done->bapp_number}}</td>
                                @else
                                    <td> - </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>