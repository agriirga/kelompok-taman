@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Tambah Akun</h2>
                    <!-- <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('infaq_rutin.index') }}">
                                <i class="material-icons">library_books</i> IR Saya    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Tambah IR
                        </li>
                    </ol> -->
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('sa.akun.store'),
                        'method' => 'post','files' => 'true', 'id'=>'form_submit' ]) !!}
                        @include('infaq_rutin.sa.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection

