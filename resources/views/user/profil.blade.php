<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Data Pribadi : 
            </h2>
        </div>

        <div class="body">
            <div class="row">
                <div class="col-lg-4 col-m-4 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        <dt>Nama :</dt>
                        <dd>{!! $user->name !!}</dd><br>
                        <dt>NIP :</dt>
                        <dd>{!! $user->nip!!}</dd><br>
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
                    </dl>
                </div>
                <div class="col-lg-4 col-m-4 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        <dt>Agama :</dt>
                        <dd>{!! $user->agama!!}</dd><br>
                        <dt>Status Nikah :</dt>
                        <dd>{!! $user->status_nikah!!}</dd><br>
                        <dt>No. Telepon :</dt>
                        <dd>{!! $user->no_telp !!}</dd><br>
                        <dt>E-mail :</dt>
                        <dd>{!! $user->email !!}</dd><br>
                        <dt>Alamat :</dt>
                        <dd>{!! $user->alamat !!}</dd><br>
                    </dl>
                </div>
                
                <div class= "col-md-12 col-md-offset-4">
                    <a class="btn btn-primary" href="{{ route('user.edit',$user) }}" role="button">
                        <i class="material-icons">library_books</i>
                        <span>Ubah </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>