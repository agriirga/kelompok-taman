<div class="row">
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('name') ? 'has-error': '' }} ">
            {!! Form::label('name', 'Nama Lengkap ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('name', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('name', '<p class="error">:message</p>') !!}
        </div>
    </div>

    {{-- <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('nip') ? 'has-error': '' }} ">
            {!! Form::label('nip', 'NIP ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nip', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nip', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}

    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('nik') ? 'has-error': '' }} ">
            {!! Form::label('nik', 'NIK ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('nik', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('nik', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('tempat_lahir') ? 'has-error': '' }} ">
            {!! Form::label('tempat_lahir', 'Tempat Lahir ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tempat_lahir', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('tempat_lahir', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">

        <div class="form-group form-float{{ $errors->has('tgl_lahir') ? 'has-error': '' }} ">
            {!! Form::label('tgl_lahir', 'Tanggal Lahir', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('tgl_lahir', null, ['class'=>'datepicker form-control', 'placeholder' => 'Pilih Tanggal']) !!}
                
            </div>
            {!! $errors->first('tgl_lahir', '<p class="error">:message</p>') !!}
        </div>

        
        {{-- <div class="form-group form-float{{ $errors->has('tgl_lahir') ? 'has-error': '' }} ">
            {!! Form::label('tgl_lahir', 'Tanggal Lahir ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {{ Form::text('tgl_lahir',null, array('class' => 'form-control', 'id' => 'datepicker','placeholder' => 'Pilih Tanggal')) }}
            </div>
            {!! $errors->first('tgl_lahir', '<p class="error">:message</p>') !!}
        </div> --}}
    </div>

    <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('jenis_kelamin') ? 'has-error': '' }} ">
            {!! Form::label('jenis_kelamin', 'Jenis Kelamin ', ['class'=>'form-label']) !!}
            
                {{-- {!! Form::text('jenis_kelamin', null, ['class'=>'form-control']) !!} --}}
                {!! Form::select('jenis_kelamin', ['L' => 'Laki-Laki', 'P' => 'Perempuan'], null,[ 'class' => 'js-selectize', 'placeholder' => 'Pilih Jenis Kelamin' ]) !!}
            
            {!! $errors->first('jenis_kelamin', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('no_telp') ? 'has-error': '' }} ">
            {!! Form::label('no_telp', 'Nomor Telepon ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('no_telp', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('no_telp', '<p class="error">:message</p>') !!}
            <i><b>format : 08XXXXXXXXXX </b></i>
        </div>
    </div>

    {{-- <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('status_nikah') ? 'has-error': '' }} ">
            {!! Form::label('status_nikah', 'Status Nikah ', ['class'=>'form-label']) !!}
            
                {!! Form::select('status_nikah', ['Menikah' => 'Menikah', 'Belum Menikah' => 'Belum Menikah', 'Duda' => 'Duda', 'Janda' => 'Janda'], null,
                [ 'class' => 'js-selectize', 'placeholder' => 'Pilih Status Nikah' ]) !!}
            
            {!! $errors->first('status_nikah', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}

    {{-- <div class="col-sm-2">
        <div class="form-group form-float{{ $errors->has('agama') ? 'has-error': '' }} ">
            {!! Form::label('agama', 'Agama ', ['class'=>'form-label']) !!}
            
                {!! Form::select('agama', ['Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Budha' => 'Budha', 'Konghucu' => 'Konghucu'], null,
                [ 'class' => 'js-selectize', 'placeholder' => 'Pilih Agama' ]) !!}
            
            {!! $errors->first('agama', '<p class="error">:message</p>') !!}
        </div>
    </div> --}}
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="form-group form-float{{ $errors->has('alamat') ? 'has-error': '' }} ">
            {!! Form::label('alamat', 'Alamat ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('alamat', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('alamat', '<p class="error">:message</p>') !!}
        </div>
    </div>

    

    @role('user_inka')
        <div class="col-sm-4">
            <div class="form-group form-float{{ $errors->has('email') ? 'has-error': '' }} ">
                {!! Form::label('email', 'E-Mail ', ['class'=>'form-label']) !!}
                <div class="form-line">
                    {!! Form::text('email', null, ['class'=>'form-control']) !!} 
                </div>
                {!! $errors->first('email', '<p class="error">:message</p>') !!}
            </div>
        </div>
    @endrole
</div>

<div class="row">
    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('bank_id') ? 'has-error': '' }} ">
            {!! Form::label('bank_id', 'Bank ', ['class'=>'form-label']) !!}
            {{-- <div class="form-line"> --}}
                {!! Form::select ('bank_id', App\mBank::get()->pluck('bank_name','id'),null,[
                    'class' => 'js-selectize',
                    'placeholder' => 'Pilih Bank ',
                    ]) 
                !!}  
            {{-- </div> --}}
                {!! $errors->first('bank_id', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('no_rek') ? 'has-error': '' }} ">
            {!! Form::label('no_rek', 'Nomor Rekening ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('no_rek', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('no_rek', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('name_rek') ? 'has-error': '' }} ">
            {!! Form::label('name_rek', 'Nama Pemilik Rekening ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('name_rek', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('name_rek', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group form-float{{ $errors->has('npwp') ? 'has-error': '' }} ">
            {!! Form::label('npwp', 'NPWP ', ['class'=>'form-label']) !!}
            <div class="form-line">
                {!! Form::text('npwp', null, ['class'=>'form-control']) !!} 
            </div>
            {!! $errors->first('npwp', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-6">
        <div class="form-group form-float{{ $errors->has('skills') ? 'has-error': '' }} ">
            {!! Form::label('skills', 'Keahlian ', ['class'=>'form-label']) !!}
            {{-- <div class="form-line"> --}}
                {!! Form::select ('skills[]', App\mFreelanceSkill::get()->pluck('skill_description','id'),is_null($user_skill) ? null : $user_skill,[
                    'class' => 'multi-selectize',
                    'multiple' => 'multiple',
                    'placeholder' => 'Pilih Keahlian ',
                    ]) 
                !!}  
            {{-- </div> --}}
                {!! $errors->first('skills', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div>

{!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  