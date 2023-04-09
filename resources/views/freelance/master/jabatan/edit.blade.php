@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Ubah Pejabat</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('admin_add_pejabat.index') }}">
                                <i class="material-icons">library_books</i> Pejabat    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Ubah Pejabat
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::model($pejabat, ['url' => route('admin_add_pejabat.update',$pejabat->id),
                        'method' => 'put']) !!}
                        @include('freelance.master.jabatan.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection