@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Add Division</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('division.index') }}">
                                <i class="material-icons">library_books</i> Division    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Add Division
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('division.store'),
                        'method' => 'post','files' => 'true' ]) !!}
                        @include('master.division.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection