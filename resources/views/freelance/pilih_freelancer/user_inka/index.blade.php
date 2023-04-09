{{-- @include('user_freelance.index') --}}

@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        View Freelancer
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">account_circle</i>   View Freelancer
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div>
                            @include('user_freelance.profil')
                        </div>
                        <div>
                            @include('user_freelance.pakta_perjanjian')
                        </div>
                        <div>
                            @include('user_freelance.lampiran')
                        </div>
                        <div>
                            @include('user_freelance.pengalaman_kerja.index')
                        </div>
                        <div>
                            @include('user_freelance.keahlian.index')
                        </div>
                        {{-- <div>
                            @include('bahasa.index')
                        </div>
                        <div>
                            @include('pendidikan_non_formal.index')
                        </div>
                        <div>
                            @include('organisasi.index')
                        </div>
                        <div>
                            @include('kerja.index')
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($job->job_status_id == 2)
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2> Form Pemilihan Freelancer</h2>
                        
                    </div>
                    <div class="body">
                        <div class="row">            
                            {!! Form::open(['url' => route('user_freelance.store_freelancer_for_job', [$user_freelance->id, $job->id]),
                                        'method' => 'post','files' => 'true']) !!} 
                                @include('freelance.pilih_freelancer.user_inka._form')
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    
</div>
@endsection