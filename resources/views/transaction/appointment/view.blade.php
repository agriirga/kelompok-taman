@extends('adminbsb.main')

@section('styles')
    <!-- Morris Chart Css-->
    <link href="{{ asset('adminbsb/plugins/morrisjs/morris.css') }}" rel="stylesheet" />
@endsection

@section('content')
<!-- <div class="container-fluid">
    <div class="block-header">
        <h2>You are login in!!</h2>
    </div>
</div> -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    {{-- <h2 align="center">
                        <i class="material-icons">train</i>
                    </h2> --}}
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="input-group input-group-lg">

                                <h2 align="center">Freelance PT INKA (Persero)</h2>
                                <h4 align="center">{!! QrCode::size(300)->backgroundColor(255,255,255)->generate($meeting->meeting_code); !!}</h4>

                                <div>
                                    <h4 align="center">{!! $meeting->user->name !!} </h4>
                                    <h4 align="center">{!! Carbon\Carbon::parse($meeting->meeting_plan)->format('d-m-Y  H:i') !!} </h4>
                                    <h4 align="center">{!! $meeting->division->div_name !!} </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <!-- Jquery CountTo Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/jquery-countto/jquery.countTo.js') }}"></script>

    <!-- Morris Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/morrisjs/morris.js') }}"></script>

    <!-- ChartJs -->
    <script src="{{ asset('adminbsb/plugins/chartjs/Chart.bundle.js') }}"></script>

    <!-- Flot Charts Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/flot-charts/jquery.flot.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/flot-charts/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/flot-charts/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/flot-charts/jquery.flot.categories.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/flot-charts/jquery.flot.time.js') }}"></script>

    <!-- Sparkline Chart Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/jquery-sparkline/jquery.sparkline.js') }}"></script>
@endsection