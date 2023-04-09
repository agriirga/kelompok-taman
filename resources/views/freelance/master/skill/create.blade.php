@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Tambah Keahlian</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('master_skill.index') }}">
                                <i class="material-icons">library_books</i> Keahlian    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Tambah Keahlian
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('master_skill.store'),
                        'method' => 'post','files' => 'true' ]) !!}
                        @include('freelance.master.skill.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection