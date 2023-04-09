<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Data Pribadi : 
            </h2>
        </div>

        <div class="body">
            <div class="row">
                @role('freelance')
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Nama :</dt>
                            <dd>{!! $user->name !!}</dd><br>
                            {{-- <dt>NIP :</dt>
                            <dd>{!! $user->nip!!}</dd><br> --}}
                            <dt>NIK  :</dt>
                            <dd>{!! $user->nik !!}</dd><br>
                            <dt>TTL :</dt>
                            <dd>{!! $user->tempat_lahir!!} , {!! $user->tgl_lahir!!}</dd><br>
                            <dt>Jenis Kelamin :</dt>
                            @if($user->jenis_kelamin == "L")
                                <dd>Laki-laki</dd><br>
                            @else
                                <dd>Perempuan</dd><br>
                            @endif

                            <dt>No. Telepon :</dt>
                            <dd>{!! $user->no_telp !!}</dd><br>
                            <dt>E-mail :</dt>
                            <dd>{!! $user->email !!}</dd><br>
                        </dl>
                    </div>
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Alamat :</dt>
                            <dd>{!! $user->alamat !!}</dd><br>

                            <dt>Bank :</dt>
                            @if(!is_null($user->bank))
                                <dd>{!! $user->bank->bank_name !!}</dd><br>
                            @else
                                <dd></dd><br>
                            @endif

                            <dt>Nomor Rekening :</dt>
                            <dd>{!! $user->no_rek !!}</dd><br>
                            <dt>Nama Pemilik Rekening :</dt>
                            <dd>{!! $user->name_rek !!}</dd><br>
                            <dt>NPWP :</dt>
                            <dd>{!! $user->npwp !!}</dd>
                        </dl>
                    </div>

                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Keahlian :</dt>
                            @foreach ($user_skill as $skill)
                                <dd>{!! $skill->skill->skill_description !!}</dd>
                            @endforeach
                        </dl>
                    </div>

                    <div class= "col-md-12 col-md-offset-4">
                        <a class="btn btn-primary" href="{{ route('user_freelance.edit',$user) }}" role="button">
                            <i class="material-icons">library_books</i>
                            <span>Ubah </span>
                        </a>
                    </div>
                @endrole

                @role('admin_freelance')
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Nama :</dt>
                            <dd>{!! $user_freelance->name !!}</dd><br>
                            {{-- <dt>NIP :</dt>
                            <dd>{!! $user_freelance->nip!!}</dd><br> --}}
                            <dt>NIK  :</dt>
                            <dd>{!! $user_freelance->nik !!}</dd><br>
                            <dt>TTL :</dt>
                            <dd>{!! $user_freelance->tempat_lahir!!} , {!! $user_freelance->tgl_lahir!!}</dd><br>
                            <dt>Jenis Kelamin :</dt>
                            @if($user_freelance->jenis_kelamin == "L")
                                <dd>Laki-laki</dd><br>
                            @else
                                <dd>Perempuan</dd><br>
                            @endif

                            <dt>No. Telepon :</dt>
                            <dd>{!! $user_freelance->no_telp !!}</dd><br>

                            <dt>E-mail :</dt>
                            <dd>{!! $user_freelance->email !!}</dd><br>

                            @if($user_freelance->is_verified == 1)
                                <dt>Status : </dt>
                                <dd><b>SUDAH VERIFIKASI</b></dd>
                            @endif
                                
                        </dl>
                    </div>
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            
                            <dt>Alamat :</dt>
                            <dd>{!! $user_freelance->alamat !!}</dd><br>
                            <dt>Bank :</dt>
                            @if(!is_null($user_freelance->bank))
                                <dd>{!! $user_freelance->bank->bank_name !!}</dd><br>
                            @else
                                <dd></dd><br>
                            @endif
                            <dt>Nomor Rekening :</dt>
                            <dd>{!! $user_freelance->no_rek !!}</dd><br>
                            <dt>Nama Pemilik Rekening :</dt>
                            <dd>{!! $user_freelance->name_rek !!}</dd><br>
                            <dt>NPWP :</dt>
                            <dd>{!! $user_freelance->npwp !!}</dd><br>
                        </dl>
                    </div>

                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Keahlian :</dt>
                            @foreach ($user_skill as $skill)
                                <dd>{!! $skill->skill->skill_description !!}</dd>
                            @endforeach
                        </dl>
                    </div>

                    @if($user_freelance->is_verified == 0)
                        <div class= "col-md-12 col-md-offset-4">
                            <a class="btn btn-primary" onclick="return confirm('Apakah anda yakin akan verifikasi ?')" href="{{ route('verif.user',$user_freelance->id) }}" role="button">
                                <i class="material-icons">verified_user</i>
                                <span>Verifikasi </span>
                            </a>
                        </div>
                    @endif
                @endrole

                @role('user_inka')
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Nama :</dt>
                            <dd>{!! $user_freelance->name !!}</dd><br>
                            {{-- <dt>NIP :</dt>
                            <dd>{!! $user_freelance->nip!!}</dd><br> --}}
                            <dt>NIK  :</dt>
                            <dd>{!! $user_freelance->nik !!}</dd><br>
                            <dt>TTL :</dt>
                            <dd>{!! $user_freelance->tempat_lahir!!} , {!! $user_freelance->tgl_lahir!!}</dd><br>
                            <dt>Jenis Kelamin :</dt>
                            @if($user_freelance->jenis_kelamin == "L")
                                <dd>Laki-laki</dd><br>
                            @else
                                <dd>Perempuan</dd><br>
                            @endif

                            <dt>No. Telepon :</dt>
                            <dd>{!! $user_freelance->no_telp !!}</dd><br>

                            <dt>E-mail :</dt>
                            <dd>{!! $user_freelance->email !!}</dd><br>
                        </dl>
                    </div>
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Alamat :</dt>
                            <dd>{!! $user_freelance->alamat !!}</dd><br>
                            <dt>Bank :</dt>
                            @if(!is_null($user_freelance->bank))
                                <dd>{!! $user_freelance->bank->bank_name !!}</dd><br>
                            @else
                                <dd></dd><br>
                            @endif
                            <dt>Nomor Rekening :</dt>
                            <dd>{!! $user_freelance->no_rek !!}</dd><br>
                            <dt>Nama Pemilik Rekening :</dt>
                            <dd>{!! $user_freelance->name_rek !!}</dd><br>
                            <dt>NPWP :</dt>
                            <dd>{!! $user_freelance->npwp !!}</dd><br>
                        </dl>
                    </div>

                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Keahlian :</dt>
                            @foreach ($user_skill as $skill)
                                <dd>{!! $skill->skill->skill_description !!}</dd>
                            @endforeach
                        </dl>
                    </div>
                @endrole

                @role('mrp')
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Nama :</dt>
                            <dd>{!! $user_freelance->name !!}</dd><br>
                            {{-- <dt>NIP :</dt>
                            <dd>{!! $user_freelance->nip!!}</dd><br> --}}
                            <dt>NIK  :</dt>
                            <dd>{!! $user_freelance->nik !!}</dd><br>
                            <dt>TTL :</dt>
                            <dd>{!! $user_freelance->tempat_lahir!!} , {!! $user_freelance->tgl_lahir!!}</dd><br>
                            <dt>Jenis Kelamin :</dt>
                            @if($user_freelance->jenis_kelamin == "L")
                                <dd>Laki-laki</dd><br>
                            @else
                                <dd>Perempuan</dd><br>
                            @endif

                            <dt>No. Telepon :</dt>
                            <dd>{!! $user_freelance->no_telp !!}</dd><br>
                        </dl>
                    </div>
                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>E-mail :</dt>
                            <dd>{!! $user_freelance->email !!}</dd><br>
                            <dt>Alamat :</dt>
                            <dd>{!! $user_freelance->alamat !!}</dd><br>
                            <dt>Bank :</dt>
                            @if(!is_null($user_freelance->bank))
                                <dd>{!! $user_freelance->bank->bank_name !!}</dd><br>
                            @else
                                <dd></dd><br>
                            @endif
                            <dt>Nomor Rekening :</dt>
                            <dd>{!! $user_freelance->no_rek !!}</dd><br>
                            <dt>Nama Pemilik Rekening :</dt>
                            <dd>{!! $user_freelance->name_rek !!}</dd><br>
                        </dl>
                    </div>

                    <div class="col-lg-4 col-m-4 " >
                        <dl class="dl-horizontal dl-small m-b-0 font-14">
                            <dt>Keahlian :</dt>
                            @foreach ($user_skill as $skill)
                                <dd>{!! $skill->skill->skill_description !!}</dd>
                            @endforeach
                        </dl>
                    </div>
                @endrole
            </div>
        </div>
    </div>
</div>