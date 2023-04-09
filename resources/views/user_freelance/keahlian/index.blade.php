<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Sertifikasi Keahlian : 
            </h2>
        </div>

        <div class="body">
            <div class="row">

                    @if($sertifikat_count < 5)
                        @role('freelance')
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                <p> 
                                    <a class="btn bg-green waves-effect" href="{{ route('pendidikan_nonformal.create') }}">Tambah Sertifikasi Keahlian </a> 
                                </p>
                            </div>
                        @endrole
                    @endif
                    
                    <div class="col-lg-12" >
                    <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Nama Pelatihan </th>
                            <th scope="col">Nama Lembaga </th>
                            <th scope="col">Tahun </th>
                            <th scope="col">lampiran </th>
                            @role('freelance')
                                <th scope="col">Ubah </th>
                                <th scope="col">Hapus </th>
                            @endrole
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($sertifikat as $sert)
                    <tr>
                        @if($sert == null)
                            <td>
                            
                            </td>

                            <td>
                            
                            </td>
                        @else
                            <td>
                                {!! $sert->nama_training !!}
                            </td>

                            <td>
                                {!! $sert->institusi !!}
                            </td>

                            <td>
                                {!! Carbon\Carbon::parse($sert->tahun)->format('Y') !!}
                            </td>

                            @if(!is_null($sert->attachment_id))
                                <td>
                                    <a href="{{ route('non.download', $sert->id) }}" >
                                        <i class="material-icons">cloud_download</i>
                                    </a>
                                </td>
                            @else
                                <td>
                                    <i class="material-icons">cloud_download</i>
                                </td>
                            @endif

                            @role('freelance')
                                <td>
                                    <a href="{{ route('pendidikan_nonformal.edit', $sert->id) }}" >
                                        <i class="material-icons">edit</i>
                                    </a>
                                </td>
                            @endrole

                        @endif
                            
                        @role('freelance')
                            <td>
                                <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('non_formal.delete', $sert->id) }}" >
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                        @endrole
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>