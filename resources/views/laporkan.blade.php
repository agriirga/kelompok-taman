<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
  <meta charset="utf-8">
  <title>WBS PT INKA (Persero)</title>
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
            <a href="{{ url('/') }}">WBS</a>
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
            <a href="{{ url('/') }}">Contact Us</a>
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
        <div class="container-fluid">
          <div class="section-header">
            <h3 class="section-title">Form Laporan</h3>
            <span class="section-divider"></span>
            <p class="section-description">Silahkan isi form dibawah ini, untuk identitas pelapor:</p>
          </div>
        </div>
        <div class="row wow fadeInUp">
          <div class="col-lg-2 col-md-2"></div>

          <div class="col-lg-8 col-md-6">
            <div class="form">
              {!! Form::open(['url' => route('lapor.store'), 'method' => 'post' , 'files' => 'true','class' => '']) !!}

              <div class="form-group {{ $errors->has('nama') ? 'has-error': '' }} ">
                {!! Form::text('nama', null, ['class'=>'form-control', 'placeholder' => 'Nama']) !!} {!! $errors->first('nama', '
                <p
                  class="error">:message</p>') !!}
              </div>

              <div class="form-group {{ $errors->has('nomor_telepon') ? 'has-error': '' }} ">
                {!! Form::text('nomor_telepon', null, ['class'=>'form-control', 'placeholder' => 'Nomor Telepon']) !!} {!! $errors->first('nomor_telepon',
                '
                <p class="error">:message</p>') !!}
              </div>

              <div class="form-group {{ $errors->has('email') ? 'has-error': '' }} ">
                {!! Form::text('email', null, ['class'=>'form-control', 'placeholder' => 'Alamat Email']) !!} {!! $errors->first('email',
                '
                <p class="error">:message</p>') !!}
              </div>

              <div class="form-group{{ $errors->has('alamat') ? 'has-error': '' }} ">
                {!! Form::text('alamat', null, ['class'=>'form-control', 'placeholder' => 'Alamat']) !!} {!! $errors->first('alamat', '
                <p
                  class="error">:message</p>') !!}
              </div>

              <div class="form-row">
                <div class="form-group col-lg-2">
                  <label>Status :</label>
                </div>
                <div class="form-group col-lg-5{{ $errors->has('tipe_user') ? 'has-error': '' }} ">
                  {!! Form::radio('tipe_user', 1, ['class'=>'form-control']) !!} Pegawai PT INKA (Persero) {!! $errors->first('tipe_user',
                  '
                  <p class="error">:message</p>') !!}
                </div>
                <div class="form-group col-lg-5{{ $errors->has('tipe_user') ? 'has-error': '' }} ">
                  {!! Form::radio('tipe_user', 2, ['class'=>'form-control']) !!} Non Pegawai PT INKA (Persero) {!! $errors->first('tipe_user',
                  '
                  <p class="error">:message</p>') !!}
                </div>
              </div>

              <div class="form-group{{ $errors->has('nomor_identitas') ? 'has-error': '' }} ">
                {!! Form::text('nomor_identitas', null, ['class'=>'form-control', 'placeholder' => 'NIK/NIP']) !!} {!! $errors->first('nomor_identitas',
                '
                <p class="error">:message</p>') !!}
              </div>
            </div>
          </div>

          <div class="col-lg-2 col-md-2"></div>

        </div>

        <div class="container-fluid">
          <div class="section-header">
            <p class="section-description">Silahkan isi form dibawah ini, untuk uraian terlapor:</p>
          </div>
        </div>

        <div class="row wow fadeInUp">
          <div class="col-lg-2 col-md-2"></div>

          <div class="col-lg-8 col-md-6">
            <div class="form">
              <div class="form-group{{ $errors->has('judul') ? 'has-error': '' }} ">
                {!! Form::text('judul', null, ['class'=>'form-control', 'placeholder' => 'Judul']) !!} {!! $errors->first('judul', '
                <p
                  class="error">:message</p>') !!}
              </div>

              <div class="form-group col-lg-6{{ $errors->has('nama_terlapor_1') ? 'has-error': '' }} ">
                {!! Form::text('nama_terlapor_1', null, ['class'=>'form-control', 'placeholder' => 'Nama Terlapor 1']) !!} {!! $errors->first('nama_terlapor_1',
                '
                <p class="error">:message</p>') !!}
              </div>

              <div class="form-group col-lg-6{{ $errors->has('nama_terlapor_1') ? 'has-error': '' }} ">
                {!! Form::text('nama_terlapor_2', null, ['class'=>'form-control', 'placeholder' => 'Nama Terlapor 2']) !!} {!! $errors->first('nama_terlapor_2',
                '
                <p class="error">:message</p>') !!}
              </div>

              <div class="form-group{{ $errors->has('tempat_kejadian') ? 'has-error': '' }} ">
                {!! Form::text('tempat_kejadian', null, ['class'=>'form-control', 'placeholder' => 'Tempat Kejadian']) !!} {!! $errors->first('tempat_kejadian',
                '
                <p class="error">:message</p>') !!}
              </div>

              <div class="form-group{{ $errors->has('waktu_kejadian') ? 'has-error': '' }} ">
                {!! Form::text('waktu_kejadian', null, ['class'=>'datepicker form-control', 'placeholder' => 'Waktu Kejadian']) !!} {!! $errors->first('waktu_kejadian',
                '
                <p class="error">:message</p>') !!}
              </div>

              <div class="form-group{{ $errors->has('uraian') ? 'has-error': '' }} ">
                {!! Form::textarea('uraian', null, ['class'=>'form-control', 'placeholder' => 'Kronologis/Uraian']) !!} {!! $errors->first('uraian',
                '
                <p class="error">:message</p>') !!}
              </div>

              <div class="form-row">
                <div class="form-group col-lg-9{{ $errors->has('file_bukti.*') ? 'has-error' : '' }}">
                  {!! Form::label('file_bukti','Pilih file lampiran', ['class'=> 'form-group col-lg-3']) !!} {!! Form::file('file_bukti[]',
                  ['multiple' => 'multiple']); !!} {!! $errors-> first('file_bukti.*', '
                  <p class="help-block">:message</p>') !!}
                </div>
              </div>

              <div class="text-center">
                <button type="submit" title="Send Message">Kirim</button>
              </div>

              {!! Form::close() !!}
            </div>
          </div>

          <div class="col-lg-2 col-md-2"></div>

        </div>

        {{--
        <div class="stepwizard">
          <div class="stepwizard-row setup-panel">
            <div class="stepwizard-step">
              <a href="#step-1" type="button" class="btn btn-primary btn-circle">1</a>
              <p>Step 1</p>
            </div>
            <div class="stepwizard-step">
              <a href="#step-2" type="button" class="btn btn-default btn-circle" disabled="disabled">2</a>
              <p>Step 2</p>
            </div>
            <div class="stepwizard-step">
              <a href="#step-3" type="button" class="btn btn-default btn-circle" disabled="disabled">3</a>
              <p>Step 3</p>
            </div>
          </div>
        </div>
        <form role="form">
          <div class="row setup-content" id="step-1">
            <div class="col-xs-12">
              <div class="col-md-12">
                <h3> Step 1</h3>
                <div class="form-group">
                  <label class="control-label">First Name</label>
                  <input maxlength="100" type="text" required="required" class="form-control" placeholder="Enter First Name" />
                </div>
                <div class="form-group">
                  <label class="control-label">Last Name</label>
                  <input maxlength="100" type="text" required="required" class="form-control" placeholder="Enter Last Name" />
                </div>
                <button class="btn btn-primary nextBtn btn-lg pull-right" type="button">Next</button>
              </div>
            </div>
          </div>
          <div class="row setup-content" id="step-2">
            <div class="col-xs-12">
              <div class="col-md-12">
                <h3> Step 2</h3>
                <div class="form-group">
                  <label class="control-label">Company Name</label>
                  <input maxlength="200" type="text" required="required" class="form-control" placeholder="Enter Company Name" />
                </div>
                <div class="form-group">
                  <label class="control-label">Company Address</label>
                  <input maxlength="200" type="text" required="required" class="form-control" placeholder="Enter Company Address" />
                </div>
                <button class="btn btn-primary nextBtn btn-lg pull-right" type="button">Next</button>
              </div>
            </div>
          </div>
          <div class="row setup-content" id="step-3">
            <div class="col-xs-12">
              <div class="col-md-12">
                <h3> Step 3</h3>
                <button class="btn btn-success btn-lg pull-right" type="submit">Finish!</button>
              </div>
            </div>
          </div>
        </form> --}}

      </div>
    </section>
    <!-- #contact -->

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

</body>

</html>