<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Kelompok Taman</title>
    <!-- Favicon-->
    <link rel="icon" href="{{ asset('adminbsb/images/logo.png')}}" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="{{ asset('adminbsb/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet">

    <!-- Selectize Css -->
    <link href="{{ asset('css/selectize.css') }}" rel="stylesheet">
    <link href="{{ asset('css/selectize.bootstrap3.css') }}" rel="stylesheet">

    <!-- Animation Css -->
    <link href="{{ asset('adminbsb/plugins/animate-css/animate.css') }}" rel="stylesheet" />

    <!-- JQuery DataTable Css -->
    <link href="{{ asset('adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">

    <!-- Datatable Css -->
    <link href="{{ asset('css/jquery.dataTables.css') }}" rel="stylesheet">
    <link href="{{ asset('css/datatables.bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/buttons.dataTables.css') }}" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="{{ asset('adminbsb/plugins/node-waves/waves.css') }}" rel="stylesheet" />

    <!-- Sweetalert Css -->
    <link href="{{ asset('adminbsb/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet" />

    <!-- Bootstrap Material Datetime Picker Css -->
    <link href="{{ asset('adminbsb/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}" rel="stylesheet" />

    <!-- Custom Css -->
    <link href="{{ asset('adminbsb/css/style.css') }}" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="{{ asset('adminbsb/css/themes/all-themes.css') }}" rel="stylesheet" />

    <!-- CSS only -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous">

    
  <!-- Sweet Alert -->
  <link href="{{asset('css/sweetalert.css')}}" rel ="stylesheet">

  <link rel="stylesheet" type="text/css" href="/pathto/css/sweetalert.css">

    <style>
        .error
        {
            color: #f5593d;
        }
    </style>

    @yield('styles')
</head>

<body class="theme-red">
    
    <!-- Main Header -->
    @include('adminbsb.main-header.main')

    <!-- Main Sidebar -->
    @include('adminbsb.main-sidebar.main')

    <!-- Content -->
    <section class="content">
        <!-- Main Flash -->
        @include('adminbsb.main-flash.main')

        @yield('content')
    </section>

        
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js">
    </script>
    
    @include('sweet::alert') 

    <!-- Jquery Core Js -->
    <script src="{{ asset('adminbsb/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap Core Js -->
    <script src="{{ asset('adminbsb/plugins/bootstrap/js/bootstrap.js') }}"></script>

    <!-- Bootstrap Notify Plugin Js -->
    {{-- <script src="{{ asset('adminbsb/plugins/bootstrap-notify/bootstrap-notify.js') }}"></script> --}}

    <!-- Waves Effect Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/node-waves/waves.js') }}"></script>

    <!-- SweetAlert Plugin Js -->
    {{-- <script src="{{ asset('js/sweetalert.min.js') }}"></script> --}}
    
    <!-- Moment Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/momentjs/moment.js') }}"></script>
    @include('sweet::alert')
    
    <!-- Bootstrap Material Datetime Picker Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>

    <script type="text/javascript">
        $(function () {
            $('.datepicker').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false,
                // lang: 'fr',
                // weekStart: 1,
                // cancelText : 'BACK',
                // minDate : new Date()
                // nowButton : true,
                // switchOnClick : true
            });
        });

        $(function () {
            $('.datepickerTahun1').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false,
            });
        });

        $(function () {
            $('.datepickerTahun2').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false,
            });
        });
    </script>

    

    <!-- Selectize Js -->
    <script src="{{ asset('js/selectize.min.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>

    <!-- Datatable Js -->
    <script src="{{ asset('js/jquery.datatables.min.js') }}"></script>
    <script src="{{ asset('js/datatables.bootstrap.js') }}"></script>
    <script src="{{ asset('js/dataTables.buttons.js') }}"></script>
    <script src="{{ asset('vendor/datatables/buttons.server-side.js') }}"></script>

    <!-- Slimscroll Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/jquery-slimscroll/jquery.slimscroll.js') }}"></script>

    <!-- Jquery CountTo Plugin Js -->
    {{-- <script src="{{ asset('adminbsb/plugins/jquery-countto/jquery.countTo.js') }}"></script> --}}

    <!-- Custom Js -->
    <script src="{{ asset('adminbsb/js/admin.js') }}"></script>
    <script src="{{ asset('adminbsb/js/pages/index.js') }}"></script>

    <!-- Demo Js -->
    <script src="{{ asset('adminbsb/js/demo.js') }}"></script>

    <!-- Ck Editor -->
    <script src="/vendor/unisharp/laravel-ckeditor/ckeditor.js"></script>
    <script src="/vendor/unisharp/laravel-ckeditor/adapters/jquery.js"></script>
    
    {{-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> --}}

    <script>
        $('textarea').ckeditor();
        // $('.textarea').ckeditor(); // if class is prefered.
    </script>

    <script>
        $('.multi-selectize').selectize({
            plugins : ['remove_button'],
            maxItems: null,
            delimiter: ',',
            persist: true,

            create: function(input) {
                return {
                    value: input,
                    text: input
                }
            }
        });
    </script>

        
    <script type="text/javascript">
        $(function () {
        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            time: false
        });
        });
    </script>

    {{-- <script src="/pathto/js/sweetalert.js"></script>
    @include('sweet::alert') --}}

    

    <script>

        function confirmLogout(){
                
            swal({
                title: "APAKAH ANDA INGIN LOGOUT ?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "YA",
                allowOutsideClick: true,
                closeOnConfirm: false
            }, function (result) {
                
                if(result == true)
                    document.getElementById('logout-form').submit();
            });
                            
        }


    </script>

    @yield('scripts')
</body>

</html>
