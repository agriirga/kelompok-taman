@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    
    <div class="row clearfix">
        
        @include('freelance.create_job.published')
        @include('freelance.job_detail.show_detail_table')
        @if($job_deal)
            @include('freelance.review_job.kontrak')
        @endif

        @include('freelance.payment.keu.review')
        @include('freelance.payment.keu.form_payment')
        
    </div>
@endsection

    
{{-- @section('scripts')
    @if(isset($dataTable))
        {!! $dataTable->scripts() !!}
    @endif
    <script type="text/javascript">
        $(function () {
          $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            time: false
          });
        });
      </script>
@endsection --}}