<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Masuk | Kelompok Taman</title>
    <!-- Favicon-->
    <link rel="icon" href="{{ asset('adminbsb/images/logo.png')}}" type="image/x-icon">


    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="{{ asset('adminbsb/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="{{ asset('adminbsb/plugins/node-waves/waves.css') }}" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="{{ asset('adminbsb/plugins/animate-css/animate.css') }}" rel="stylesheet" />

    <!-- Custom Css -->
    <link href="{{ asset('adminbsb/css/style.css') }}" rel="stylesheet">
</head>

<body class="login-page">
    <div class="login-box">
        <br><br><br>
        <div class="logo">
            <a href="{{ url('/') }}"><b>Kelompok Taman <br> Kota Madiun</b></a>
            {{-- <small>Admin BootStrap Based - Material Design</small> --}}
        </div>
        <div class="card">
            <div class="body">
                {!! Form::open(['url' => route('login'),
                    'method' => 'post' , 'id' => 'sign_in']) !!}
                {{-- <form id="sign_in" method="POST"> --}}
                    <div class="msg"><b>Silahkan login untuk memulai !</b></div>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">person</i>
                        </span>
                        
                        <div class="form-line">
                            {!! Form::text('email', null, ['class'=>'form-control', 'placeholder' => 'kode pengguna']) !!} 
                        </div>
                        {!! $errors->first('email', '<p class="error">:message</p>') !!}


                    </div>
                    <!-- <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">person</i>
                        </span>
                        <div class="form-line">
                            <input type="text" class="form-control" name="username" placeholder="Kode Pengguna" required autofocus>
                        </div>
                    </div>  -->
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">lock</i>
                        </span>
                        <div class="form-line">
                            {!! Form::password('password', ['class'=>'form-control', 'placeholder' => 'Password']) !!} 
                        </div>
                        {!! $errors->first('password', '<p class="error">:message</p>') !!}
                    </div>
                    

                    <div class="row">
                        
                        <div class="col-xs-offset-4 col-xs-4">
                            {{-- <button class="btn btn-block bg-pink waves-effect" type="submit">SIGN IN</button> --}}
                            {!! Form::submit ('MASUK !!',['type' => 'submit', 'class'=>'btn btn-block bg-black waves-effect']) !!} 
                        </div>
                    </div>

                    {!! Form::close() !!}
                    
                </form>
            </div>
        </div>
    </div>

    <!-- Jquery Core Js -->
    <script src="{{ asset('adminbsb/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap Core Js -->
    <script src="{{ asset('adminbsb/plugins/bootstrap/js/bootstrap.js') }}"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="{{ asset('adminbsb/plugins/node-waves/waves.js') }}"></script>

    <!-- Validation Plugin Js -->
    {{-- <script src="../../plugins/jquery-validation/jquery.validate.js"></script> --}}

    <!-- Custom Js -->
    <script src="{{ asset('adminbsb/js/admin.js') }}"></script>
    <script src="{{ asset('adminbsb/js/pages/index.js') }}"></script>
</body>

</html>