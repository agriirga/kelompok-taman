@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Ubah Data Personal</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('home') }}">
                                <i class="material-icons">library_books</i> Beranda   
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Ubah Data Personal
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::model(null, ['url' => route('user.update',$user->id),
                        'method' => 'put']) !!}
                        @include('infaq_rutin.akun.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection