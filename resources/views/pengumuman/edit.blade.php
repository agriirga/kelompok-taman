@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Ubah Pengumuman
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">info</i>  Ubah Pengumuman
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            {!! Form::model($pengumuman, ['url' => route('update.pengumuman', [$pengumuman->id]),
                                'method' => 'put','files' => 'true' ]) !!}
                                @include('pengumuman.form_edit')
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection