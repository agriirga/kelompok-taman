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
                                {{-- <h1 align="center">Selamat Datang</h1>
                                <h4 align="center">{{env('APP_NAME',"APPS")}}</h4> --}}
                                {{-- <h2 align="center">Pengumuman Tahapan Tes Potensi Akademik. </h2>
                                <h2 align="center"> Untuk detail tata cara penggunaan dapat diunduh melalui tautan berikut : </h2>
                                <h3 align="center"><a href="{{ route('tpa.download') }}">Tata Cara TPA</a></h4> --}}
                                    
                                {{-- <h2 align="center">Pengumuman Tahapan Tes Potensi Akademik. </h2>
                                <h2 align="center"> Untuk detail tata cara dapat diunduh melalui tautan berikut : </h2>
                                <h3 align="center"><a href="{{ route('tpa.download') }}">Tata Cara TPA</a></h4> --}}

                                {{-- <h1 align="center">PEMBERITAHUAN</h1>

                                <h2> Kepada segenap Peserta Test TPA Rekrutmen PT INKA (Persero) 2020. </h2>
                                <h2 > Terkait pelaksanaan Test yang dilakukan secara online pada hari ini, dimana terjadi kendala teknis yang tidak diharapkan.
                                    Bersama ini, Panitia Rekrutmen menginformasikan : </h2>

                                <h2 > 1. Panitia akan melakukan evaluasi teknis terkait Test TPA Online yang dilaksanakan; </h2>
                                <h2 > 2. Hasil Test hari ini dinyatakan DIBATALKAN;</h2>
                                <h2 > 3. Tentang teknis Test TPA pengganti akan kami informasikan selanjutnya;</h2>
                                 
                                                                <br><br>                                  
                                <h2> Demikian pemberitahuan ini, atas perhatiannya disampaikan terimakasih. </h2>

                                <h2> Panitia Rekrutmen PT INKA (Persero) 2020 </h2> --}}

                                @if($pengumuman)
                                    <h1 align="center">{!! $pengumuman->judul !!}</h1>
                                    <h3>{!! $pengumuman->pengumuman !!}</h3>
                                    <br>
                                    @foreach ($lampiran as $lamp)
                                        <a href="{{ route('download.pengumuman', $lamp->id) }}" >
                                            {{-- <i class="material-icons">cloud_download</i> --}}
                                            {!!
                                                $lamp->getFileName()
                                            !!}
                                        </a><br>
                                    @endforeach
                                @else
                                    <h1 align="center">Belum ada pengumuman</h1>
                                @endif
                                    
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