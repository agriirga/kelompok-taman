@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Master Pelamar
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">library_books</i>  Master Pelamar
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            {{--  <p> <a class="btn bg-green waves-effect" href="{{ route('oka.create') }}">Tambah Oka</a> </p>  --}}

                            {{-- <a class="btn btn-info" data-toggle="modal" data-target="#pertanyaanModal" href="{{route('t_appointment.create')}}">
                                <i class="glyphicon glyphicon-plus"></i>
                                Add Appointment</a> --}}
                                <p>
                                    <a class="btn bg-green waves-effect" href="{{ route('master_user.create') }}">Tambah Pelamar</a> 
                                    <a class="btn bg-green waves-effect" href="{{ route('download.user') }}">Unduh Excel</a>
                                    {{-- <a class="btn bg-green waves-effect" href="{{ route('view.all') }}">view Excel</a> --}}
                                </p>
                                
                                

                            <div class="table-responsive">
                                {!! $dataTable->table(['class' => 'table-striped', 'width' => '100%']) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    {!! $dataTable->scripts() !!}
@endsection