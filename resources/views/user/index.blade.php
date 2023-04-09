@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Profile
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">account_circle</i>  Profile
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div>
                            @include('user.profil')
                        </div>
                        <div>
                            @include('user.lampiran')
                        </div>
                        <div>
                            @include('pendidikan_formal.index')
                        </div>
                        <div>
                            @include('bahasa.index')
                        </div>
                        <div>
                            @include('pendidikan_non_formal.index')
                        </div>
                        <div>
                            @include('organisasi.index')
                        </div>
                        <div>
                            @include('kerja.index')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection