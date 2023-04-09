<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Pengalaman Organisasi : 
            </h2>
        </div>

        <div class="body">
            <div class="row">

                    @if($organisasi_count < 5)
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <p> 
                                {{-- <a class="btn bg-green waves-effect" href="{{ route('t_appointment.create') }}">Add Appointment</a>  --}}
                                <a class="btn bg-green waves-effect" href="{{ route('organisasi.create') }}">Tambah Pengalaman Organisasi</a> 
                            </p>
                        </div>
                    @endif
                    
                    <div class="col-lg-12" >
                    <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Tahun </th>
                            <th scope="col">Nama Organisasi </th>
                            <th scope="col">Posisi </th>
                            <th scope="col">Uraian Tugas </th>
                            <th scope="col">Lampiran </th>
                            <th scope="col">Ubah </th>
                            <th scope="col">Hapus </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($organisasi as $organ)
                    <tr>
                        @if($organ == null)
                            <td>
                            
                            </td>

                            <td>
                            
                            </td>
                        @else
                            <td>
                                {!! Carbon\Carbon::parse($organ->tahun)->format('Y') !!}
                            </td>

                            <td>
                                {!! $organ->nama_organisasi !!}
                            </td>

                            <td>
                                {!! $organ->posisi !!}
                            </td>

                            <td>
                                {!! $organ->uraian_tugas !!}
                            </td>

                            @if(!is_null($organ->attachment_id))
                                <td>
                                    <a href="{{ route('org.download', $organ->id) }}" >
                                        <i class="material-icons">cloud_download</i>
                                    </a>
                                </td>
                            @else
                                <td>
                                    <i class="material-icons">cloud_download</i>
                                </td>
                            @endif

                            <td>
                                <a href="{{ route('organisasi.edit', $organ->id) }}" >
                                    <i class="material-icons">edit</i>
                                </a>
                            </td>
                        @endif

                            <td>
                                <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('organisasi.delete', $organ->id) }}" >
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <i><b>*maksimal 5 Pengalaman Organisasi</b></i>
    </div>
</div>