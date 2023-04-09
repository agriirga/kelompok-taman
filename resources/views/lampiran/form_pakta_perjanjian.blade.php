<div class="row">
    <div class="col-lg-5 col-m-3" >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($nda))
                <dd>
                    <a class="btn bg-green waves-effect" href="{{ route('nda.download', $user_freelance->id) }}"><b>Unduh Perjanjian Kerahasiaan (NDA)</b></a>
                </dd>
            @else
                <dd>
                    <p><h5>Belum Unggah Perjanjian Kerahasiaan (NDA) </h5></p>
                </dd>
            @endif
        </dl>
    </div>

    <div class="col-lg-5 col-m-3" >
        <dl class="dl-horizontal dl-small m-b-0 font-14">
            @if(!is_null($pakta_int))
                <dd>
                    <a class="btn bg-green waves-effect" href="{{ route('pakta_int.download', $user_freelance->id) }}"><b>Unduh Pakta Integritas</b></a>
                </dd>
            @else
                <dd>
                    <p><h5>Belum Unggah Pakta Integritas </h5></p>
                </dd>
            @endif
        </dl>
    </div>
</div>

@role('freelance')
    <div class="row">
        <div class="col-sm-2"></div>
        <div class="col-sm-4">
            <div class="form-group form-float{{ $errors->has('attachment_nda') ? 'has-error' : '' }}">
                {!! Form::label('attachment_nda','NDA (format .pdf)', ['class'=> 'form-label']) !!}
                {!! Form::file('attachment_nda'); !!}
                {!! $errors->first('attachment_nda', '<p class="error">:message</p>') !!}
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group form-float{{ $errors->has('attachment_pakta') ? 'has-error' : '' }}">
                {!! Form::label('attachment_pakta','Pakta Integritas (format .PDF)', ['class'=> 'form-label']) !!}
                {!! Form::file('attachment_pakta'); !!}
                {!! $errors->first('attachment_pakta', '<p class="error">:message</p>') !!}
            </div>
        </div>
    </div>
@endrole

@role('freelance')
    {!! Form::submit ('Confirm',['class'=>'btn btn-primary waves-effect']) !!}  
    <br><br>
    <div><b><i>*maksimal ukuran lampiran 1mb</i></b></div>
@endrole