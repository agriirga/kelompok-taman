@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Edit Appointments</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('t_appointment.index') }}">
                                <i class="material-icons">library_books</i> List of Appointments    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Edit Appointments
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::model($meeting, ['url' => route('t_appointment.update',$meeting->id),
                        'method' => 'put']) !!}
                        @include('transaction.appointment.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection