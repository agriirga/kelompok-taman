<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Data Detail Pekerjaan</h2>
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
            
            @role('user_inka')
                @if($job->job_status_id < 2)
                    <div class="row">
                        {!! Form::open(['url' => route('freelance_job.store_detail',$job->id),
                            'method' => 'post','files' => 'true']) !!}
                            @include('freelance.job_detail._form')
                        {!! Form::close() !!}
                    </div>
                @endif
            @endrole

                <div class="row clearfix">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        {{-- <p> <a class="btn bg-green waves-effect" href="{{ route('freelance_job.create') }}">Tambah Detail Pekerjaan</a> </p> --}}
                        <div class="table-responsive">
                            
                            {!! $dataTable->table(['class' => 'table-striped', 'width' => '100%']) !!}
                        </div>
                    </div>
                </div>

              
            {{-- </div> --}}
           
        </div>
    </div>
</div>