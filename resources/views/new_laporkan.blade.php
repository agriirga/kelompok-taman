<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
  <meta charset="utf-8">
  <title>Whistleblowing  PT INKA (Persero)</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link href="{{ asset('avilon/img/log.png') }}" rel="icon">
  <link href="{{ asset('avilonimg/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,700|Open+Sans:300,300i,400,400i,700,700i" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

  <!-- Bootstrap CSS File -->
  <link href="{{ asset('avilon/lib/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

  <!-- Selectize Css -->
  <link href="{{ asset('css/selectize.css') }}" rel="stylesheet">
  <link href="{{ asset('css/selectize.bootstrap3.css') }}" rel="stylesheet">

  <!-- Bootstrap Material Datetime Picker Css -->
  <link href="{{ asset('adminbsb/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}"
    rel="stylesheet" />

  <!-- Libraries CSS Files -->
  <link href="{{ asset('avilon/lib/animate/animate.min.css') }}" rel="stylesheet">
  <link href="{{ asset('avilon/lib/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
  <link href="{{ asset('avilon/lib/ionicons/css/ionicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('avilon/lib/magnific-popup/magnific-popup.css') }}" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="{{ asset('avilon/css/style.css') }}" rel="stylesheet">

  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .stepwizard-step p {
      margin-top: 0px;
      color: #000000;
    }

    .stepwizard-row {
      display: table-row;
    }

    .stepwizard {
      display: table;
      width: 100%;
      position: relative;
    }

    .stepwizard-step button[disabled] {
      /*opacity: 1 !important;
          filter: alpha(opacity=100) !important;*/
    }

    .stepwizard .btn.disabled,
    .stepwizard .btn[disabled],
    .stepwizard fieldset[disabled] .btn {
      opacity: 1 !important;
      color: #000000;
    }

    .stepwizard-row:before {
      top: 14px;
      bottom: 0;
      position: absolute;
      content: " ";
      width: 100%;
      height: 1px;
      z-index: 0;
    }

    .stepwizard-step {
      display: table-cell;
      text-align: center;
      position: relative;
    }

    .btn-circle {
      width: 30px;
      height: 30px;
      text-align: center;
      padding: 6px 0;
      font-size: 12px;
      line-height: 1.428571429;
      border-radius: 15px;
    }
  </style>

  <!-- =======================================================
    Theme Name: Avilon
    Theme URL: https://bootstrapmade.com/avilon-bootstrap-landing-page-template/
    Author: BootstrapMade.com
    License: https://bootstrapmade.com/license/
  ======================================================= -->
</head>

<body>

  <!--==========================
    Header
  ============================-->
  <header id="header">
    <div class="container">

      <div id="logo" class="pull-left">
        <!-- <h1><a href="#intro" class="scrollto">Apps IT</a></h1> -->
        <!-- Uncomment below if you prefer to use an image logo -->
        <a href="http://www.inka.co.id" target="_blank">
          <img src="{{ asset('avilon/img/apps_it/logo inka.png') }}" width="60%" height="60%" alt="" title="">
        </a>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li>
            <a href="{{ url('/') }}">Home</a>
          </li>
          <li>
            <a href="{{ url('/') }}">Whistleblowing </a>
          </li>
          <li class="menu-active">
            <a href="#intro">Laporkan</a>
          </li>
          <li>
            <a href="{{ url('/') }}">FAQ</a>
          </li>
          <!-- <li><a href="#pricing">Pricing</a></li>
          <li><a href="#team">Team</a></li>
          <li><a href="#gallery">Gallery</a></li>
          <li class="menu-has-children"><a href="">Drop Down</a>
            <ul>
              <li><a href="#">Drop Down 1</a></li>
              <li class="menu-has-children"><a href="#">Drop Down 2</a>
                <ul>
                  <li><a href="#">Deep Drop Down 1</a></li>
                  <li><a href="#">Deep Drop Down 2</a></li>
                  <li><a href="#">Deep Drop Down 3</a></li>
                  <li><a href="#">Deep Drop Down 4</a></li>
                  <li><a href="#">Deep Drop Down 5</a></li>
                </ul>
              </li>
              <li><a href="#">Drop Down 3</a></li>
              <li><a href="#">Drop Down 4</a></li>
              <li><a href="#">Drop Down 5</a></li>
            </ul>
          </li> -->
          <li>
            <a href="{{ url('/') }}">Hubungi Kami</a>
          </li>
        </ul>
      </nav>
      <!-- #nav-menu-container -->
    </div>
  </header>
  <!-- #header -->

  <section id="intro" style="height: 100%;">
      <section id="contact">
     


      <div class="container" style="margin-top: 100px;">
        @if(count($errors->all()) > 0)
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="body">
                    <div class="alert alert-danger" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                          @foreach ($errors->all() as $message)           
                            {!! $message !!} <br>
                          @endforeach
                    </div>
                </div>
            </div>
        </div>  
        @endif     

        <div class="container-fluid">
          <div class="stepwizard">
            <div class="stepwizard-row setup-panel">
              <!-- <div class="stepwizard-step col-xs-6">
                <a href="#step-1" type="button" class="btn btn-success btn-circle">1</a>
                <p>
                  <small>Identitas Pelapor</small>
                </p>
              </div> -->
              <!-- <div class="stepwizard-step col-xs-6">
                <a href="#step-2" type="button" class="btn btn-default btn-circle" disabled="disabled">2</a>
                <p>
                  <small>Data Laporan </small>
                </p>
              </div> -->
              
            </div>
          </div>
          {!! Form::open(['url' => route('lapor.store'), 'method' => 'post' , 'files' => 'true','class' => '', 'role' => 'form']) !!}
          {{-- <form role="form"> --}}
            <!-- <div class="text-center font-white"><h3>Form Pelaporan</h3></div> -->
            <div class="panel panel-primary setup-content" id="step-1">
              <div class="panel-heading">
                <h3 class="panel-title">Identitas Pelapor</h3>
              </div>
              <div class="panel-body">

              <div class="form-row">
                  <div class="form-group col-lg-12">
                    {!! Form::text('nama', null, ['class'=>'form-control', 'placeholder' => 'Nama']) !!}
                  </div>
                  <!-- <div class="form-group col-lg-6">
                    {!! Form::text('nomor_identitas', null, ['class'=>'form-control', 'placeholder' => 'NIK']) !!} 
                  </div> -->
              </div>

              <div class="form-row">
                  <div class="form-group col-lg-6">
                    {!! Form::text('email', null, ['class'=>'form-control', 'placeholder' => 'Alamat Email']) !!}
                  </div>
                  <div class="form-group col-lg-6">
                    {!! Form::text('nomor_telepon', null, ['class'=>'form-control', 'placeholder' => 'Nomor Telepon']) !!} 
                  </div>
              </div>
              
              
                  <!-- <button class="btn btn-primary nextBtn pull-right" type="button">Next</button> -->
                </div>
              </div>

              <div class="panel panel-primary setup-content" id="step-1">
                  <div class="panel-heading">
                    <h3 class="panel-title">Data Laporan</h3>
                  </div>
                <div class="panel-body">

                <div class="form-group">
                    {!! Form::select('t_kategori_id', ['' => '']+App\tKategori::pluck('deskripsi_kategori','id')->all(), null, [ 'class' => 'js-selectize', 'placeholder' => 'Kategori Kejadian' ]) !!}
                </div>

                <div class="form-row">
                  <div class="form-group col-lg-6">
                    {!! Form::text('nama_terlapor_1', null, ['class'=>'form-control', 'placeholder' => 'Nama Terlapor 1']) !!}
                  </div>
                  <div class="form-group col-lg-6">
                    {!! Form::text('nama_terlapor_2', null, ['class'=>'form-control', 'placeholder' => 'Nama Terlapor 2']) !!} 
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-lg-6">
                    {!! Form::text('tempat_kejadian', null, ['class'=>'form-control', 'placeholder' => 'Tempat Kejadian']) !!}
                  </div>
                  <div class="form-group col-lg-6">
                    {!! Form::text('waktu_kejadian', null, ['class'=>'datepicker form-control', 'placeholder' => 'Waktu Kejadian']) !!}
                  </div>
                </div>

                <div class="form-group">
                  {!! Form::textarea('uraian', null, ['class'=>'form-control', 'placeholder' => 'Kronologis/Uraian']) !!} 
                </div>

                <div class="form-row">
                  <div class="form-group col-lg-9">
                    {!! Form::label('file_bukti','Pilih file lampiran', ['class'=> 'form-group col-lg-3']) !!} {!! Form::file('file_bukti[]',
                    ['multiple' => 'multiple']); !!} 
                  </div>
                </div>

                  <button class="btn btn-primary nextBtn pull-right" type="submit">Kirim Laporan</button>
            </div>

          {!! Form::close() !!}
          {{-- </form> --}}
        </div>
      </div>
    </section>

  </section>
  <!-- #intro -->

  <!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 text-lg-left text-center">
          <div class="copyright">
            &copy; Copyright
            <strong>Avilon</strong>. All Rights Reserved
          </div>
          <div class="credits">
            <!--
              All the links in the footer should remain intact.
              You can delete the links only if you purchased the pro version.
              Licensing information: https://bootstrapmade.com/license/
              Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/buy/?theme=Avilon
            -->
            Designed by
            <a href="https://bootstrapmade.com/">BootstrapMade</a>
          </div>
        </div>
        <!-- <div class="col-lg-6">
          <nav class="footer-links text-lg-right text-center pt-2 pt-lg-0">
            <a href="#intro" class="scrollto">Home</a>
            <a href="#about" class="scrollto">About</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Use</a>
          </nav>
        </div> -->
      </div>
    </div>
  </footer>
  <!-- #footer -->

  <a href="#" class="back-to-top">
    <i class="fa fa-chevron-up"></i>
  </a>

  <!-- JavaScript Libraries -->
  <script src="{{ asset('avilon/lib/jquery/jquery.min.js')}}"></script>
  <script src="{{ asset('avilon/lib/jquery/jquery-migrate.min.js') }}"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <!-- Waves Effect Plugin Js -->
  <script src="{{ asset('adminbsb/plugins/node-waves/waves.js') }}"></script>

  <!-- SweetAlert Plugin Js -->
  {{--
  <script src="{{ asset('adminbsb/plugins/sweetalert/sweetalert.min.js') }}"></script> --}}

  <!-- Moment Plugin Js -->
  <script src="{{ asset('adminbsb/plugins/momentjs/moment.js') }}"></script>

  <!-- Bootstrap Material Datetime Picker Plugin Js -->
  <script src="{{ asset('adminbsb/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>

  <script type="text/javascript">
    $(function () {
      $('.datepicker').bootstrapMaterialDatePicker({
        format: 'YYYY-MM-DD',
        time: false
      });
    });
  </script>


  <!-- Selectize Js -->
  <script src="{{ asset('js/selectize.min.js') }}"></script>
  <script src="{{ asset('js/custom.js') }}"></script>

  <script src="{{ asset('avilon/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('avilon/lib/easing/easing.min.js') }}"></script>
  <script src="{{ asset('avilon/lib/wow/wow.min.js') }}"></script>
  <script src="{{ asset('avilon/lib/superfish/hoverIntent.js') }}"></script>
  <script src="{{ asset('avilon/lib/superfish/superfish.min.js') }}"></script>
  <script src="{{ asset('avilon/lib/magnific-popup/magnific-popup.min.js') }}"></script>

  <!-- Contact Form JavaScript File -->
  <script src="{{ asset('avilon/contactform/contactform.js') }}"></script>

  <!-- Template Main Javascript File -->
  <script src="{{ asset('avilon/js/main.js') }}"></script>
  <!-- <script>
    $(document).ready(function () {

    var navListItems = $('div.setup-panel div a'),
        allWells = $('.setup-content'),
        allNextBtn = $('.nextBtn');

    allWells.hide();

    navListItems.click(function (e) {
        e.preventDefault();
        var $target = $($(this).attr('href')),
            $item = $(this);

        if (!$item.hasClass('disabled')) {
            navListItems.removeClass('btn-success').addClass('btn-default');
            $item.addClass('btn-success');
            allWells.hide();
            $target.show();
            $target.find('input:eq(0)').focus();
        }
    });

    allNextBtn.click(function () {
        var curStep = $(this).closest(".setup-content"),
            curStepBtn = curStep.attr("id"),
            nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next().children("a"),
            curInputs = curStep.find("input[type='text'],input[type='url']"),
            isValid = true;

        $(".form-group").removeClass("has-error");
        for (var i = 0; i < curInputs.length; i++) {
            if (!curInputs[i].validity.valid) {
                isValid = false;
                $(curInputs[i]).closest(".form-group").addClass("has-error");
            }
        }

        if (isValid) nextStepWizard.removeAttr('disabled').trigger('click');
    });

    $('div.setup-panel div a.btn-success').trigger('click');
});
  </script> -->
</body>

</html>