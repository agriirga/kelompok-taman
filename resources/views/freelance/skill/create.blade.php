@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Tambah Keahlian
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">account_circle</i>  Tambah Keahlian
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            {!! Form::open(['url' => route('skill_user.store'),
                                'method' => 'post','files' => 'true' ]) !!}
                                @include('freelance.skill.form')
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection