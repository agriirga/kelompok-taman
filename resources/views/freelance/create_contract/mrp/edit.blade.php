@extends('adminbsb.main')

@section('content')
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Edit Kontrak</h2>
        </div>
        <div class="body">

            <div class="row">
                {!! Form::model($job_deal, ['url' => route('mrp_kontrak.update_contract',$job_deal->id),
                    'method' => 'put', 'files' => 'true']) !!}
                    @include('freelance.create_contract.mrp.form_edit')
                {!! Form::close() !!}

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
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
@endsection