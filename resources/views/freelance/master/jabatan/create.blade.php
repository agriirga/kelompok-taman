@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Tambah Pejabat</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('admin_add_pejabat.index') }}">
                                <i class="material-icons">library_books</i> Pejabat    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Tambah Pejabat
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('admin_add_pejabat.store'),
                        'method' => 'post','files' => 'true' ]) !!}
                        @include('freelance.master.jabatan.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection