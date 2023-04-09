@extends('adminbsb.main')

@section('content')
{{-- @php $group = 'master'; $page = 't_kategori'; @endphp --}}
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                            <i class="material-icons">library_books</i> Tambah Pekerjaan
                        </li>
                    </ol>
                </div>
                <div class="body">
                    @if(is_null($job))
                        {!! Form::open(['url' => route('freelance_job.store'),
                            'method' => 'post','files' => 'true']) !!}
                            @include('freelance.create_job.user_inka.form')
                        {!! Form::close() !!}
                    @else
                        {!! Form::open(['url' => route('freelance_job.update',[$job->id]),
                            'method' => 'put','files' => 'true']) !!}
                            @include('freelance.create_job.user_inka.form')
                        {!! Form::close() !!}
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection