@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default" style="background-color: lightgrey; border-color: black">
                <div class="panel-heading" style="border-color: black"><b>Register</b></div>

                <div class="panel-body">
                    <form class="form-horizontal" method="POST" enctype = "multipart/form-data" action="{{ route('register') }} ">
                        {{ csrf_field() }}

                        {{-- <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">Nama Lengkap</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>

                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        <div class="form-group{{ $errors->has('name') ? 'has-error': '' }} ">
                            {!! Form::label('name', 'Nama Lengkap ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::text('name', null, ['class'=>'form-control']) !!} 
                            </div>
                            {!! $errors->first('name', '<p class="error">:message</p>') !!}
                        </div>

                        {{-- <div class="form-group{{ $errors->has('nip') ? ' has-error' : '' }}">
                            <label for="nip" class="col-md-4 control-label">NIP</label>

                            <div class="col-md-6">
                                <input id="nip" type="text" class="form-control" name="nip" value="{{ old('nip') }}" required autofocus>

                                @if ($errors->has('nip'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('nip') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('nip') ? 'has-error': '' }} ">
                            {!! Form::label('nip', 'NIP ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::text('nip', null, ['class'=>'form-control']) !!} 
                            </div>
                            {!! $errors->first('nip', '<p class="error">:message</p>') !!}
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('nik') ? ' has-error' : '' }}">
                            <label for="nik" class="col-md-4 control-label">Nomor KTP</label>

                            <div class="col-md-6">
                                <input id="nik" type="text" class="form-control" name="nik" value="{{ old('nik') }}" required autofocus>

                                @if ($errors->has('nik'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('nik') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        <div class="form-group{{ $errors->has('nik') ? 'has-error': '' }} ">
                            {!! Form::label('nik', 'NIK ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::text('nik', null, ['class'=>'form-control']) !!} 
                            </div>
                            {!! $errors->first('nik', '<p class="error">:message</p>') !!}
                        </div>

                        {{-- <div class="form-group{{ $errors->has('tempat_lahir') ? ' has-error' : '' }}">
                            <label for="tempat_lahir" class="col-md-4 control-label">Tempat Lahir</label>

                            <div class="col-md-6">
                                <input id="tempat_lahir" type="text" class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required autofocus>

                                @if ($errors->has('tempat_lahir'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('tempat_lahir') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('tempat_lahir') ? 'has-error': '' }} ">
                            {!! Form::label('tempat_lahir', 'Tempat Lahir ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::text('tempat_lahir', null, ['class'=>'form-control']) !!} 
                            </div>
                            {!! $errors->first('tempat_lahir', '<p class="error">:message</p>') !!}
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('tgl_lahir') ? ' has-error' : '' }}">
                            <label for="tgl_lahir" class="col-md-4 control-label">Tanggal Lahir</label>

                            <div class="col-md-6">
                                <input id="tgl_lahir" type="text" class="form-control" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required autofocus>

                                @if ($errors->has('tgl_lahir'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('tgl_lahir') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('tgl_lahir') ? 'has-error': '' }} ">
                            {!! Form::label('tgl_lahir', 'Tanggal Lahir ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {{ Form::text('tgl_lahir',null, array('class' => 'form-control', 'id' => 'datepicker','placeholder' => 'Pilih Tanggal')) }}
                            </div>
                            {!! $errors->first('tgl_lahir', '<p class="error">:message</p>') !!}
                        </div> --}}


                        {{-- <div class="form-group{{ $errors->has('jenis_kelamin') ? ' has-error' : '' }}">
                            <label for="jenis_kelamin" class="col-md-4 control-label">Jenis Kelamin</label>

                            <div class="col-md-6">
                                <input id="jenis_kelamin" type="text" class="form-control" name="jenis_kelamin" value="{{ old('jenis_kelamin') }}" required autofocus>

                                @if ($errors->has('jenis_kelamin'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('jenis_kelamin') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        <div class="form-group{{ $errors->has('jenis_kelamin') ? 'has-error': '' }} ">
                            {!! Form::label('jenis_kelamin', 'Jenis Kelamin ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {{-- {!! Form::text('jenis_kelamin', null, ['class'=>'form-control']) !!}  --}}
                                {!! Form::select('jenis_kelamin', ['L' => 'Laki-Laki', 'P' => 'Perempuan'], null,[ 'class' => 'js-selectize', 'placeholder' => 'Pilih Jenis Kelamin' ]) !!}
                            </div>
                            {!! $errors->first('jenis_kelamin', '<p class="error">:message</p>') !!}
                        </div>
                        

                        {{-- <div class="form-group{{ $errors->has('status_nikah') ? ' has-error' : '' }}">
                            <label for="status_nikah" class="col-md-4 control-label">Status Pernikahan</label>

                            <div class="col-md-6">
                                <input id="status_nikah" type="text" class="form-control" name="status_nikah" value="{{ old('status_nikah') }}" required autofocus>

                                @if ($errors->has('status_nikah'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status_nikah') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('status_nikah') ? 'has-error': '' }} ">
                            {!! Form::label('status_nikah', 'Status Nikah ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::select('status_nikah', ['Menikah' => 'Menikah', 'Belum Menikah' => 'Belum Menikah', 'Duda' => 'Duda', 'Janda' => 'Janda'], null,
                                [ 'class' => 'js-selectize', 'placeholder' => 'Pilih Status Nikah' ]) !!}
                            </div>
                            {!! $errors->first('status_nikah', '<p class="error">:message</p>') !!}
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('agama') ? ' has-error' : '' }}">
                            <label for="agama" class="col-md-4 control-label">Agama </label>

                            <div class="col-md-6">
                                <input id="agama" type="text" class="form-control" name="agama" value="{{ old('agama') }}" required autofocus>

                                @if ($errors->has('agama'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('agama') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('agama') ? 'has-error': '' }} ">
                            {!! Form::label('agama', 'Agama ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::select('agama', ['Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Budha' => 'Budha', 'Konghucu' => 'Konghucu'], null,
                                [ 'class' => 'js-selectize', 'placeholder' => 'Pilih Agama' ]) !!}
                            </div>
                            {!! $errors->first('agama', '<p class="error">:message</p>') !!}
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('alamat') ? ' has-error' : '' }}">
                            <label for="alamat" class="col-md-4 control-label">Alamat </label>

                            <div class="col-md-6">
                                <input id="alamat" type="text" class="form-control" name="alamat" value="{{ old('alamat') }}" required autofocus>

                                @if ($errors->has('alamat'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('alamat') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('alamat') ? 'has-error': '' }} ">
                            {!! Form::label('alamat', 'Alamat ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::text('alamat', null, ['class'=>'form-control']) !!} 
                            </div>
                            {!! $errors->first('alamat', '<p class="error">:message</p>') !!}
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('kode_pos') ? ' has-error' : '' }}">
                            <label for="kode_pos" class="col-md-4 control-label">Kode Pos </label>

                            <div class="col-md-6">
                                <input id="kode_pos" type="text" class="form-control" name="kode_pos" value="{{ old('kode_pos') }}" required autofocus>

                                @if ($errors->has('kode_pos'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('kode_pos') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}

                        {{-- <div class="form-group{{ $errors->has('kode_pos') ? 'has-error': '' }} ">
                            {!! Form::label('kode_pos', 'Kode Pos ', ['class'=>'col-md-4 control-label']) !!}
                            <div class="col-md-6">
                                {!! Form::text('kode_pos', null, ['class'=>'form-control']) !!} 
                            </div>
                            {!! $errors->first('kode_pos', '<p class="error">:message</p>') !!}
                        </div> --}}

                        {{-- <div class="form-group">
                            <label for="photo">Attach a photograph</label>
                            <input type="file" name="photo" id="photo" accept="image/*" class="form-control-file">
                        </div> --}}

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">Alamat E-Mail</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Password</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>

                        {{-- <div class="form-group{{ $errors->has('id_card') ? ' has-error' : '' }}">
                            <label for="id_card"class="col-md-4 control-label">ID CARD</label>
                            
                            <div class="col-md-6">
                                <input type="file" name="id_card" id="id_card" accept="image/*" class="form-control-file">
                        
                                @if ($errors->has('id_card'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('id_card') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div> --}}
                        
                        <div class="form-group"> 
                            <div class="col-md-4"></div>
                            <div class="col-md-8"><a href="{{ route('syarat.download') }}"> &nbsp; &nbsp; &nbsp; Unduh Syarat Ketentuan</a></div>
                        </div>

                        <div class="form-check">
                            <div class="col-md-4"></div>
                            <div class="col-md-8">
                                <input type="checkbox" name="keberatan">
                                <label> <b>Saya menyetujui syarat dan ketentuan dalam sistem</b> </label>
                            </div>
                            <div class="col-md-4"></div>
                            <div class="col-md-8"><label> <b>Freelancer PT INKA (Persero)</b> </label>
                                
                            </div>
                        </div>

                        <br><br><br>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-danger">
                                    <b>Register</b>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
