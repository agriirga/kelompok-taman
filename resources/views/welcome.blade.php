{{-- <!doctype html> --}}
{{-- <html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css">

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Raleway', sans-serif;
                font-weight: 100;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <div class="flex-center position-ref full-height">
            @if (Route::has('login'))
                <div class="top-right links">
                    @if (Auth::check())
                        <a href="{{ url('/home') }}">Home</a>
                    @else
                        <a href="{{ url('/login') }}">Login</a>
                        <a href="{{ url('/register') }}">Register</a>
                    @endif
                </div>
            @endif

            <div class="content">
                <div class="title m-b-md">
                    Laravel
                </div>

                <div class="links">
                    <a href="https://laravel.com/docs">Documentation</a>
                    <a href="https://laracasts.com">Laracasts</a>
                    <a href="https://laravel-news.com">News</a>
                    <a href="https://forge.laravel.com">Forge</a>
                    <a href="https://github.com/laravel/laravel">GitHub</a>
                </div>
            </div>
        </div>
    </body>
</html> --}}

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <title>WHISTLEBLOWING PT INKA (Persero)</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link href="{{ asset('avilon/img/log.png') }}" rel="icon">
  <!-- <link href="{{ asset('avilonimg/apple-touch-icon.png') }}" rel="apple-touch-icon"> -->

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,700|Open+Sans:300,300i,400,400i,700,700i" rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="{{ asset('avilon/lib/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="{{ asset('avilon/lib/animate/animate.min.css') }}" rel="stylesheet">
  <link href="{{ asset('avilon/lib/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
  <link href="{{ asset('avilon/lib/ionicons/css/ionicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('avilon/lib/magnific-popup/magnific-popup.css') }}" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="{{ asset('avilon/css/style.css') }}" rel="stylesheet"> 

  <!-- Sweet Alert -->
  <link href="{{asset('css/sweetalert.css')}}" rel ="stylesheet">
  
  <!-- =======================================================
    Theme Name: Avilon
    Theme URL: https://bootstrapmade.com/avilon-bootstrap-landing-page-template/
    Author: BootstrapMade.com
    License: https://bootstrapmade.com/license/
  ======================================================= -->
  
  <script src='https://www.google.com/recaptcha/api.js'></script>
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
        <a href="http://www.inka.co.id" target="_blank"><img src="{{ asset('avilon/img/apps_it/logo inka.png') }}" width="60%" height="60%" alt="" title=""></a>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-active"><a href="#intro">Home</a></li>
          <li><a href="#about">Whistleblowing</a></li>
          
          <li><a href="#faq">FAQ</a></li>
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
          <li><a href="#contact">Hubungi Kami</a></li>
          <li><a href="{{ route('home') }}">Sign In</a></li>
        </ul>
      </nav><!-- #nav-menu-container -->
    </div>
  </header><!-- #header -->

  <!--==========================
    Intro Section
  ============================-->
  <section id="intro">

    <div class="intro-text">
      <h2>Selamat Datang di Whistleblowing </h2>
      <h2>PT INKA (Persero)</h2>
      <h2> </h2>
      <p>Apabila Anda Melihat, Mengalami atau Mengetahui Tindakan Pelanggaran oleh Karyawan INKA</p>
      <!-- <a href="#about" class="btn-get-started">Laporkan</a> -->
    </div>

    <div class="product-screens">

      <div class="product-screen-8 wow fadeInUp" data-wow-delay="0.2s" data-wow-duration="1.2s">
        <img src="{{ asset('avilon/img/2rev.png') }}" alt="">
      </div>
            
      <div class="product-screen-7 wow fadeInUp" data-wow-delay="0.2s" data-wow-duration="1.0s">
        <img src="{{ asset('avilon/img/3rev.png') }}" alt=""> 
      </div>

      <div class="product-screen-9 wow fadeInUp" data-wow-delay="0.2s" data-wow-duration="0.8s">
        <img src="{{ asset('avilon/img/1rev.png') }}" alt="">
      </div>
    </div>

  </section><!-- #intro -->

  <main id="main">

    <!--==========================
      About Us Section
    ============================-->
    <section id="about" class="section-bg">
      <div class="container-fluid">
        <div class="section-header">
          <h3 class="section-title">Whistleblowing</h3>
          <span class="section-divider"></span>
          <p class="section-description">
          Whistleblowing System adalah aplikasi yang disediakan oleh PT INKA (Persero) bagi Anda yang memiliki<br>
            informasi dan ingin melaporkan suatu perbuatan berindikasi pelanggaran yang dilakukan oleh INSAN INKA       
          </p>
        </div>

        <!-- <div class="row">
          <div class="col-lg-6 about-img wow fadeInLeft">
            <img src="img/des1.jpg" alt="">
          </div>

          <div class="col-lg-6 content wow fadeInRight">
            <h2 style="padding-top: 15%;">Fokus kami kepada materi informasi yang Anda Laporkan</h2>
            <p>Anda tidak perlu khawatir terungkapnya identitas diri anda karena PT INKA (Persero) akan MERAHASIAKAN IDENTITAS DIRI ANDA sebagai whistleblowing. PT INKA (Persero) menghargai informasi yang Anda laporkan.</p>
          </div>
        </div> -->

      </div>

      <section id="more-features" class="section-bg">
      <div class="container">

        <div class="section-header">
          <h3 class="section-title">Ruang Lingkup</h3>
          <span class="section-divider"></span>
          <!-- <p class="section-description">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque</p> -->
        </div>

        <div class="row">

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title" style="display: inline-block;line-height: 2.5;"><a>Benturan Kepentingan</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Gratifikasi</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Kecurangan</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInRight">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Penyelewengan Uang Perseroan</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInRight">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Penggelapan Aset</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInRight">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Pembocoran Rahasia</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Penyalahgunaan Jabatan</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a>Penyalahgunaan dan Pemalsuan Data</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a>Pelanggaran Etika dan Perbuatan Asusila</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInRight">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Penipuan</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInRight">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Pencurian</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="box3 wow fadeInRight">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a> </a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Pemerasan</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>

          <div class="col-sm-4">
            <div class="boxc wow fadeInLeft">
              {{--<div class="icon"><i class="ion-ios-stopwatch-outline"></i></div>--}}
              <h4 class="title"><a style="display: inline-block;line-height: 2.5;">Korupsi</a></h4>
              {{--<p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident etiro rabeta lingo.</p>--}}
            </div>
          </div>
          
          {{--<div class="col-lg-6">
            <div class="box wow fadeInRight">
              <div class="icon"><i class="ion-ios-bookmarks-outline"></i></div>
              <h4 class="title"><a href="">Dolor Sitema</a></h4>
              <p class="description">Minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat tarad limino ata nodera clas.</p>
            </div>
          </div>--}}

        </div>
      </div>
      </section>
      <!-- #more-features -->
    </section>
    <!-- #about -->

    <!--==========================
      Call To Action Section
    ============================-->
    <section id="call-to-action">
      <div class="container">
        <div class="row">
          <div class="col-lg-9 text-center text-lg-left">
            <h3 class="cta-title">Laporkan Pelanggaran</h3>
            <p class="cta-text">Anda tidak perlu khawatir terungkapnya identitas diri anda karena PT INKA (Persero) 
            akan <b>MERAHASIAKAN IDENTITAS DIRI ANDA</b> sebagai whistleblower. PT INKA (Persero) menghargai informasi yang Anda laporkan. 
            Fokus kami kepada materi informasi yang Anda Laporkan</p>
          </div>
          <div class="col-lg-3 cta-btn-container text-center">
            <a class="cta-btn align-middle" href="{{ route('lapor.create') }}">Laporkan</a>
          </div>
        </div>

      </div>
    </section>
    <!-- #call-to-action -->

    <!--==========================
      Frequently Asked Questions Section
    ============================-->
    <section id="faq" class="section-bg">
      <div class="container">

        <div class="section-header">
          <h3 class="section-title">Frequently Asked Questions</h3>
          <span class="section-divider"></span>
          {{--  <p class="section-description">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque</p>   --}}
        </div>

        <ul id="faq-list" class="wow fadeInUp">
          @foreach($faqs as $key=>$question)
            <?php
                $link_button = "#faq" . $key; $link_refer = "faq" . $key;
            ?>

            <li>
              <a data-toggle="collapse" class="collapsed" href={{ $link_button }}>
                {!! $question->question !!}
                <i class="ion-android-remove"></i></a>
              <div id={{ $link_refer }} class="collapse" data-parent="#faq-list">
                <ul>
                @foreach ($question->answers as $answer )
                  
                    <li>
                      <p>{!! $answer->answer !!}</p>
                    </li>
                  
                @endforeach
                </ul>
              </div>  
              
            </li>
          @endforeach()


        </ul>

      </div>
    </section>
    <!-- #faq -->

    <!--==========================
      Contact Section
    ============================-->
    <section id="contact">
      <div class="container">
        <div class="row wow fadeInUp">

          <div class="col-lg-4 col-md-4">
            <div class="contact-about text-center">
              <h3><b>Hubungi Kami</b></h3>

              <video width="320" height="240" controls>
                    <source src="{{URL::asset('avilon/img/WBSFIX.mp4')}}" type="video/mp4">
                  Your browser does not support the video tag.
              </video>

              <p>Tim Pelaporan Pelanggaran<br>
              Surat Resmi:<br>
              Direksi PT Industri Kereta Api (Persero)<br>
              u.p Direktur Keuangan dan SDM<br>
              Jl. Yos Sudarso No. 71 Madiun 63122
              </p>
              <div class="social-links">
                <a href="https://twitter.com/ptinka" class="twitter" target="_blank"><i class="fa fa-twitter"></i></a>
                <a href="https://www.facebook.com/ptinkapersero" class="facebook" target="_blank"><i class="fa fa-facebook"></i></a>
                <a href="https://www.instagram.com/pt_inka/" class="instagram" target="_blank"><i class="fa fa-instagram"></i></a>
                <!-- <a href="#" class="google-plus"><i class="fa fa-google-plus"></i></a> -->
                <a href="https://www.linkedin.com/showcase/13311077/" class="linkedin" target="_blank"><i class="fa fa-linkedin"></i></a>
              </div>
              <!-- <div class="align-center"><img src="{{ asset('avilon/img/apps_it/logo inka.png') }}" width="60%" height="60%" alt="" title=""></div> -->
            </div>
          </div>

          <div class="col-lg-3 col-md-4">
            <div class="info">
              <div>
                <i class="ion-ios-location-outline"></i>
                <p>Jl. Yos Sudarso No. 71<br>Madiun 63122, Jawa Timur</p>
              </div>

              <div>
                <i class="ion-email-unread"></i>
                <p>whistleblowing@inka.co.id</p>
              </div>

              <div>
                <i class="ion-ios-telephone-outline"></i>
                <p>(0351) 452271-74</p>
              </div>

              <div>
                <i class="ion-ios-printer-outline"></i>
                <p>(0351) 452275</p>
              </div>

              <div>
                <i class="ion-link"></i>
                <p><a href="http://www.inka.co.id" target="_blank">inka.co.id</a></p>
              </div>

            </div>
          </div>

          <div class="col-lg-5 col-md-8">
            <div class="form">
              <div id="sendmessage">Your message has been sent. Thank you!</div>
              <div id="errormessage">Error</div>
              <form action="" method="post" role="form" class="contactForm" id="contactForm">
                <div class="form-row">
                {{ csrf_field() }}
                  <div class="form-group col-lg-6">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Nama" data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
                    <div class="validation"></div>
                  </div>
                  <div class="form-group col-lg-6">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email" data-rule="email" data-msg="Please enter a valid email" />
                    <div class="validation"></div>
                  </div>
                </div>
                <div class="form-group">
                  <textarea class="form-control" name="message" id="message"  rows="5" data-rule="required" data-msg="Please write something for us" placeholder="Pesan"></textarea>
                  <div class="validation"></div>
                </div>
                <div class="form-group" >
                  
                  <!-- {!!app('captcha')->display()!!} -->
                  <div id="recaptcha-box">
                      {{--  <div id="getdata" class="g-recaptcha" data-sitekey={!! $recaptcha_key !!}></div>  --}}
                      {!! app('captcha')->display() !!} 
                  </div>
                </div>
                <div class="text-center"><button type="submit" title="Send Message">Kirim Pesan</button></div>
                </form>
            </div>
          </div>

        </div>

      </div>
    </section><!-- #contact -->

  </main>

  <!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 text-lg-left text-center">
          <div class="copyright">
            &copy; Copyright <strong>Avilon</strong>. All Rights Reserved
          </div>
          <div class="credits">
            <!--
              All the links in the footer should remain intact.
              You can delete the links only if you purchased the pro version.
              Licensing information: https://bootstrapmade.com/license/
              Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/buy/?theme=Avilon
            -->
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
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
  </footer><!-- #footer -->

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <!-- JavaScript Libraries -->

  <script src="{{ asset('js/sweetalert.min.js') }}"></script>
  @include('sweet::alert')


  <script src="{{ asset('avilon/lib/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('avilon/lib/jquery/jquery-migrate.min.js') }}"></script>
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
