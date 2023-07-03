@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Download Laporan Bulanan</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('infaq_rutin.index') }}">
                                <i class="material-icons">library_books</i> Beranda    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Download Lap Bulanan
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('ku.download_data_bulanan'),
                        'method' => 'post','files' => 'true', 'id'=>'form_submit' ]) !!}
                        @include('infaq_rutin.ku.lap_bulanan.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection


@section('scripts')
    <script>
        
    </script>
@endsection