@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Edit User</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('master_user.index') }}">
                                <i class="material-icons">library_books</i> User    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Edit User
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::model($user, ['url' => route('master_user.update',$user->id),
                        'method' => 'put']) !!}
                        @include('master.user.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection