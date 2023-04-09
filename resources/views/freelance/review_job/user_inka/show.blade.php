@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        @if(Auth::user()->hasRole('user_inka'))
            @if($job->job_status_id >= 2)
                @include('freelance.create_job.published')
            @else
                @include('freelance.create_job.user_inka.form_create')
            @endif
        @elseif(Auth::user()->hasRole('mrp'))
            @if($job->job_status_id >= 2)
                @include('freelance.create_job.published')           
            @else
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="card">
                        <div class="header">
                            <h2>Data Pekerjaan</h2>
                            <ol class="breadcrumb">
                                <li>
                                    <a href="{{ route('freelance_job.index') }}">
                                        <i class="material-icons">library_books</i> Daftar Pekerjaan
                                    </a>
                                </li>
                                <li class="active">
                                    <i class="material-icons">library_books</i> Detail Pekerjaan
                                </li>
                            </ol>
                        </div>
                        <div class="body">
                            
                            @include('freelance.job_header.show_header')
                            
                            {{-- @include('freelance.job_detail.job_button') --}}
                        
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="card">
                        
                        <div class="body">
                            
                            @include('freelance.create_job.mrp.create')
                                                
                        </div>
                    </div>
                </div>
            @endif

            

            {{-- @if($job->job_status_id < 2)
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="card">
                        
                        <div class="body">
                            
                            @include('freelance.create_job.mrp.create')
                                                
                        </div>
                    </div>
                </div>
            @endif --}}

        @else
            @include('freelance.create_job.published')
        @endif
        
        {{-- @if($job->job_status_id != 1)
            @include('freelance.job_detail.show_detail')
        @else
            @include('freelance.job_detail.show_detail_table')
        @endif --}}
        @if(Auth::user()->hasRole('freelance'))
            @include('freelance.progress_job.freelancer.show_detail_table')
        @elseif(Auth::user()->hasRole('user_inka'))
            @if($job_dtl)          
                @include('freelance.review_job.user_inka.review')
            @else
                @include('freelance.review_job.user_inka.show_detail_table')
            
            @endif
        @else
            @include('freelance.job_detail.show_detail_table')
        @endif

        @if(Auth::user()->hasRole('mrp'))
            @if($job->job_status_id == 3)
                @include('freelance.create_contract.mrp.create')
            @elseif($job->job_status_id == 4)
                @include('freelance.create_contract.mrp.show')
            @endif
        @endif
        
        @if(Auth::user()->hasRole('user_inka'))
            @if($job->job_status_id == 2)
                @include('freelance.apply_job.applicant')
            @endif
        @endif
        
</div>
@endsection

    
@section('scripts')
    @if(isset($dataTable))
        {!! $dataTable->scripts() !!}
    @endif
    <script type="text/javascript">
        $(function () {
          $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            time: false
          });
        });
      </script>
@endsection