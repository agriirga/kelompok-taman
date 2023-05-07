@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    
    <div class="row clearfix">
        
        @include('infaq_rutin._show_detail')
        {{-- @include('infaq_rutin.ku._verifikasi') --}}
    </div>

    <div class="row clearfix">
        
        @include('infaq_rutin.ku._verifikasi')
    </div>
@endsection