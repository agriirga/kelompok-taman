@role('user_inka')
    @if($job->job_status_id <= 0)
        <div class="row">
            <div class="col-md-1">

            </div>
            
            <div class="col-md-1">
                {{-- <p>Durasi (hari)</p> --}}
                <p> <a class="btn bg-green waves-effect" href="{{ route('freelance_job.edit',$job->id) }}">Edit Pekerjaan</a> </p>
            
            </div>

            <div class="col-md-3">

            </div>
            
            <div class="col-md-1">
                <p> <a class="btn bg-green waves-effect" onclick="return confirm('Yakin akan Submit Pekerjaan ?')" href="{{ route('freelance_job.release_job', $job->id) }}">Submit Pekerjaan</a> </p>
            
            </div>
        </div>
    @endif
@endrole

@role('mrp')
    @if($job->job_status_id == 1)
        <div class="row">
            <div class="col-md-1">

            </div>
            
            <div class="col-md-1">
                {{-- <p>Durasi (hari)</p> --}}
                <p> <a class="btn bg-green waves-effect" onclick="return confirm('Yakin akan Terbitkan Pekerjaan ?')" href="{{ route('freelance_job.publish_job',$job->id) }}">Terbitkan Pekerjaan </a> </p>
            
            </div>
            
            {{-- <div class="col-md-1">
                <p> <a class="btn bg-green waves-effect" onclick="return confirm('Yakin akan Release Job ?')" href="{{ route('freelance_job.release_job', $job->id) }}">Rilis Pekerjaan</a> </p>
            
            </div> --}}
        </div>
    @endif
@endrole

@role('freelance')
    {{-- @if($job->job_status_id == 2)
        <div class="row">
            <div class="col-md-6">
                <p> <a class="btn bg-green waves-effect" href="{{ route('freelance_job.apply_job',$job->id) }}">Apply Job</a> </p>
            </div>
        </div>
    @endif --}}

    @if($job->job_status_id == 2)
        @if(is_null($user_apply))
            {{-- @if($user_apply->user_id == $user->id) --}}
                <div class="row">
                    {!! Form::open(['url' => route('freelance_job.apply_job',$job->id),
                        'method' => 'post','files' => 'true']) !!}
                        @include('freelance.apply_job.form')
                    {!! Form::close() !!}
                </div>
            {{-- @endif --}}
        @endif
    @endif
@endrole