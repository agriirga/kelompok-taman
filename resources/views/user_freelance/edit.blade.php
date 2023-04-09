@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Edit Profile
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">account_circle</i>  Edit Profile
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="body">
                        {!! Form::model($user, ['url' => route('user_freelance.update',$user->id),
                            'method' => 'put', 'files' => 'true']) !!}
                            @include('user_freelance.form')
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection