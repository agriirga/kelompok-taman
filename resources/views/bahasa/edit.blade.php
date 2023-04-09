@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Ubah Penguasaan Bahasa Asing
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">account_circle</i>  Ubah Penguasaan Bahasa Asing
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            {!! Form::model($bahasa, ['url' => route('bahasa.update', $bahasa->id),
                                'method' => 'put','files' => 'true' ]) !!}
                                @include('bahasa.form')
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection