@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Ubah Proyek</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('master_project.index') }}">
                                <i class="material-icons">library_books</i> Proyek    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Ubah Proyek
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::model($project, ['url' => route('master_project.update',$project->id),
                        'method' => 'put']) !!}
                        @include('freelance.master.project.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection