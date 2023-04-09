<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Pakta Integritas dan Perjanjian Kerja : 
            </h2>
        </div>

        <div class="body">
            <div class="row">
                @role('freelance')
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <p>
                            <a class="btn bg-green waves-effect" href="{{ route('nda_temp.download') }}"><b>Unduh Template Form Perjanjian Kerahasiaan (NDA)</b></a> 
                            <a class="btn bg-green waves-effect" href="{{ route('perjanjian_temp.download') }}"><b>Unduh Template Form Pakta Integritas</b></a> 
                        </p>
                    </div>
                    <br><br><br>
                @endrole

                <div class="col-lg-12 col-m-12">
                    {!! Form::open(['url' => route('upload.attachment'),
                        'method' => 'post','files' => 'true' ]) !!}
                        @include('lampiran.form_pakta_perjanjian')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>