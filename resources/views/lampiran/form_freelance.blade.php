<div class="row">
    @if(!is_null($foto))
        <div class="col-lg-3 col-m-3 ">
    @else
        <div class="col-lg-4 col-m-3 ">
    @endif
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($foto))
                <dt>
                    <img src="data:image/jpeg;base64,{{base64_encode($pic) }}" 
                        alt="Foto"
                        style='height: 50%; width: 50%; object-fit: contain'/>
                </dt>
            @else
                <dt>
                    <p><h5>Belum Unggah Foto </h5></p>
                </dt>
            @endif
        </dl>
    </div>

    <div class="col-lg-4 col-m-3 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($ktp))
                <dd>
                    <a class="btn bg-green waves-effect" href="{{ route('ktp.download', $user_freelance->id) }}"><b>Unduh KTP</b></a>
                    {{-- <img src="data:image/jpeg;base64,{{base64_encode($pic_ktp) }}" 
                        alt="KTP"
                        style='height: 50%; width: 50%; object-fit: contain; font-weight: bold'/> --}}
                </dd>
            @else
                <dt>
                    <p><h5>Belum Unggah KTP </h5></p>
                </dt>
            @endif
        </dl>
    </div>

    <div class="col-lg-3 col-m-3 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($npwp))
                <dd>
                    <a class="btn bg-green waves-effect" href="{{ route('npwp.download', $user_freelance->id) }}"><b>Unduh NPWP</b></a>
                    {{-- <img src="data:image/jpeg;base64,{{base64_encode($pic_ktp) }}" 
                        alt="KTP"
                        style='height: 50%; width: 50%; object-fit: contain; font-weight: bold'/> --}}
                </dd>
            @else
                <dt>
                    <p><h5>Belum Unggah NPWP </h5></p>
                </dt>
            @endif
        </dl>
    </div>

    {{-- <div class="col-lg-1 col-m-1 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            <br>
        </dl>
    </div> --}}

    {{-- <div class="col-lg-3 col-m-3 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($sehat))
                <dd>
                    <a class="btn bg-green waves-effect" href="{{ route('surat_sehat.download') }}">Unduh Surat Sehat</a>  --}}
                    {{-- <img src="data:image/jpeg;base64,{{base64_encode($pic_sehat) }}" 
                        alt="Surat Sehat"
                        style='height: 50%; width: 50%; object-fit: contain; font-weight: bold'/> --}}
                {{-- </dd>
            @endif
        </dl>
    </div> --}}
</div>

@role('freelance')
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group form-float{{ $errors->has('attachment_foto') ? 'has-error' : '' }}">
                {!! Form::label('attachment_foto','Foto (format .png, .jgp)', ['class'=> 'form-label']) !!}
                {!! Form::file('attachment_foto'); !!}
                {!! $errors->first('attachment_foto', '<p class="error">:message</p>') !!}
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group form-float{{ $errors->has('attachment') ? 'has-error' : '' }}">
                {!! Form::label('attachment','KTP (format .PDF)', ['class'=> 'form-label']) !!}
                {!! Form::file('attachment'); !!}
                {!! $errors->first('attachment', '<p class="error">:message</p>') !!}
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group form-float{{ $errors->has('attachment_npwp') ? 'has-error' : '' }}">
                {!! Form::label('attachment_npwp','NPWP (format .PDF)', ['class'=> 'form-label']) !!}
                {!! Form::file('attachment_npwp'); !!}
                {!! $errors->first('attachment_npwp', '<p class="error">:message</p>') !!}
            </div>
        </div>
    </div>
@endrole

<div class="row">
    {{-- <div class="col-lg-3 col-m-3 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($skck))
                <dt>
                    <a class="btn bg-green waves-effect" href="{{ route('skck.download') }}">Unduh SKCK</a>  --}}
                    {{-- <img src="data:image/jpeg;base64,{{base64_encode($pic_skck) }}" 
                        alt="SKCK"
                        style='height: 50%; width: 50%; object-fit: contain; font-weight: bold'/> --}}
                {{-- </dt>
            @endif
        </dl>
    </div> --}}

    {{-- <div class="col-lg-3 col-m-3 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($rekomendasi))
                <dd>

                    <a class="btn bg-green waves-effect" href="{{ route('rekom_surat.download') }}">Unduh Surat Rekomendasi</a>  --}}
                    {{-- <img src="data:pdf;base64,{{base64_encode($pic_rekomendasi) }}" 
                        alt="Surat Rekomendasi"
                        style='height: 50%; width: 50%; object-fit: contain; font-weight: bold'/> --}}
                {{-- </dd>
            @endif
        </dl>
    </div> --}}

    <div class="col-lg-1 col-m-1 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            <br>
        </dl>
    </div>

    {{-- <div class="col-lg-4 col-m-4 " >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($pernyataan))
                <dd>
                    <a class="btn bg-green waves-effect" href="{{ route('surat_pernyataan.download') }}">Unduh Surat Pernyataan</a> --}}
                    {{-- <img src="data:image/jpeg;base64,{{base64_encode($pic_pernyataan) }}" 
                        alt="Surat Pernyataan"
                        style='height: 50%; width: 50%; object-fit: contain; font-weight: bold'/> --}}
                {{-- </dd>
            @endif
        </dl>
    </div> --}}
</div>

{{-- <div class="row">
    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('attachment_skck') ? 'has-error' : '' }}">
            {!! Form::label('attachment_skck','SKCK (format .PDF)', ['class'=> 'form-label']) !!}
            {!! Form::file('attachment_skck'); !!}
            {!! $errors->first('attachment_skck', '<p class="error">:message</p>') !!}
        </div>
    </div>

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('attachment_rekomendasi') ? 'has-error' : '' }}">
            {!! Form::label('attachment_rekomendasi','Surat Rekomendasi (format .PDF)', ['class'=> 'form-label']) !!}
            {!! Form::file('attachment_rekomendasi'); !!}
            {!! $errors->first('attachment_rekomendasi', '<p class="error">:message</p>') !!}
        </div>
    </div>    

    <div class="col-sm-4">
        <div class="form-group form-float{{ $errors->has('attachment_pernyataan') ? 'has-error' : '' }}">
            {!! Form::label('attachment_pernyataan','Surat Pernyataan (format .PDF)', ['class'=> 'form-label']) !!}
            {!! Form::file('attachment_pernyataan'); !!}
            {!! $errors->first('attachment_pernyataan', '<p class="error">:message</p>') !!}
        </div>
    </div>
</div> --}}

@role('freelance')
    {!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  
    <br><br>
    <div><b><i>*maksimal ukuran lampiran 1mb</i></b></div>
@endrole