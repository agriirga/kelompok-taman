@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    
    <div class="row clearfix">
        
        @include('infaq_rutin._show_detail')
        {{-- @include('freelance.create_job.published')
        @include('freelance.job_detail.show_detail_table')
        @if($job_deal)
            @include('freelance.review_job.kontrak')
        @endif --}}
    </div>
@endsection