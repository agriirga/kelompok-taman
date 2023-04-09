@extends('adminbsb.main')

@section('content')
@php $group = 'master'; $page = 't_kategori'; @endphp
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Data Kategori Kejadian</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('t_kategori.index') }}">
                                <i class="material-icons">library_books</i> Data Kategori Kejadian
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Tambah Data Kategori Kejadian
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('t_kategori.store'),
                        'method' => 'post','files' => 'true']) !!}
                        @include('t_kategori._form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection