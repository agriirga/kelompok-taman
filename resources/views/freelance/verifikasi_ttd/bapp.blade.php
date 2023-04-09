{{-- @include('user_freelance.index') --}}

@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Verifikasi TTD 
                    </h2>
                    {{-- <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">account_circle</i>   Dokumen BAPP
                        </li>
                    </ol> --}}
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div>
                            @include('freelance.verifikasi_ttd._bapp')
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    
</div>
@endsection