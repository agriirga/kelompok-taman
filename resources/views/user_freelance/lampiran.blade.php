<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Lampiran Data Diri : 
            </h2>
        </div>

        <div class="body">
            <div class="row">
                {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <p>
                        <a class="btn bg-green waves-effect" href="{{ route('pernyataan_temp.download') }}">Unduh Template Form Pernyataan</a> 
                        <a class="btn bg-green waves-effect" href="{{ route('rekom_temp.download') }}">Unduh Template Form Rekomendasi Internal</a> 
                    </p>
                </div>
                <br> --}}
                {{-- <div class="col-lg-3 col-m-3 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        @if(!is_null($foto))
                            <dd>
                                <img src="data:image/jpeg;base64,{{base64_encode($pic) }}" 
                                    alt="ID CARD"
                                    style='height: 50%; width: 50%; object-fit: contain'/>
                            </dd>
                        @endif
                    </dl>
                </div>

                <div class="col-lg-3 col-m-3 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        @if(!is_null($ktp))
                            <dd>
                                <img src="data:image/jpeg;base64,{{base64_encode($pic_ktp) }}" 
                                    alt="ID CARD"
                                    style='height: 50%; width: 50%; object-fit: contain'/>
                            </dd>
                        @endif
                    </dl>
                </div>

                <div class="col-lg-3 col-m-3 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        @if(!is_null($rekomendasi))
                            <dd>
                                <img src="data:image/jpeg;base64,{{base64_encode($pic_rekomendasi) }}" 
                                    alt="ID CARD"
                                    style='height: 50%; width: 50%; object-fit: contain'/>
                            </dd>
                        @endif
                    </dl>
                </div> --}}

                {{-- <div class="col-lg-3 col-m-3 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        @if(!is_null($pakta))
                            <dd>
                                <img src="data:image/jpeg;base64,{{base64_encode($pic_pakta) }}" 
                                    alt="ID CARD"
                                    style='height: 50%; width: 50%; object-fit: contain'/>
                            </dd>
                        @endif
                    </dl>
                </div> --}}

                {{-- <div class="col-lg-3 col-m-3 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        @if(!is_null($pernyataan))
                            <dd>
                                <img src="data:image/jpeg;base64,{{base64_encode($pic_pernyataan) }}" 
                                    alt="ID CARD"
                                    style='height: 50%; width: 50%; object-fit: contain'/>
                            </dd>
                        @endif
                    </dl>
                </div>

                <div class="col-lg-3 col-m-3 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        @if(!is_null($pernyataan))
                            <dd>
                                <img src="data:image/jpeg;base64,{{base64_encode($pic_pernyataan) }}" 
                                    alt="ID CARD"
                                    style='height: 50%; width: 50%; object-fit: contain'/>
                            </dd>
                        @endif
                    </dl>
                </div>

                <div class="col-lg-3 col-m-3 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        @if(!is_null($pernyataan))
                            <dd>
                                <img src="data:image/jpeg;base64,{{base64_encode($pic_pernyataan) }}" 
                                    alt="ID CARD"
                                    style='height: 50%; width: 50%; object-fit: contain'/>
                            </dd>
                        @endif
                    </dl>
                </div> --}}

                <div class="col-lg-12 col-m-12">
                    {!! Form::open(['url' => route('upload.attachment'),
                        'method' => 'post','files' => 'true' ]) !!}
                        @include('lampiran.form_freelance')
                    {!! Form::close() !!}
                </div>
                
                  
            </div>
        </div>
    </div>
</div>