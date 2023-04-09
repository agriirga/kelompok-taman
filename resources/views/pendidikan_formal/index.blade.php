<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Pendidikan Terakhir : 
            </h2>
        </div>

        <div class="body">
            <div class="row">

                @if($formal_count < 1)
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <p> 
                            {{-- <a class="btn bg-green waves-effect" href="{{ route('t_appointment.create') }}">Add Appointment</a>  --}}
                            <a class="btn bg-green waves-effect" href="{{ route('pendidikan_formal.create') }}">Tambah Riwayat Pendidikan</a> 
                        </p>
                    </div>
                @endif
                    
                    <div class="col-lg-12" >
                    <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Priode </th>
                            <th scope="col">Tingkat Pendidikan </th>
                            <th scope="col">Sekolah </th>
                            <th scope="col">Jurusan </th>
                            <th scope="col">No. Ijasah </th>
                            <th scope="col">Nilai </th>
                            <th scope="col">Lampiran </th>
                            <th scope="col">Ubah </th>
                            <th scope="col">Hapus </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($formal as $pendidikan)
                    <tr>
                        @if($pendidikan == null)
                            <td>
                            
                            </td>

                            <td>
                            
                            </td>
                        @else
                            <td>
                                {!! Carbon\Carbon::parse($pendidikan->periode_awal)->format('Y') !!} - {!! Carbon\Carbon::parse($pendidikan->periode_akhir)->format('Y') !!}
                            </td>

                            <td>
                                {!! $pendidikan->tingkat_pendidikan !!}
                            </td>

                            <td>
                                {!! $pendidikan->sekolah !!}
                            </td>

                            @if(!is_null($pendidikan->jurusan))
                                <td>
                                    {!! $pendidikan->jurusan !!}
                                </td>
                            @else
                                <td>
                                    -
                                </td>
                            @endif

                            <td>
                                {!! $pendidikan->no_ijasah !!}
                            </td>

                            <td>
                                {!! $pendidikan->nilai !!}
                            </td>

                            
                            @if(!is_null($pendidikan->attachment_id))
                                <td>
                                    <a href="{{ route('formal.download', $pendidikan->id) }}" >
                                        <i class="material-icons">cloud_download</i>
                                    </a>
                                </td>
                            @else
                                <td>
                                    <i class="material-icons">cloud_download</i>
                                </td>
                            @endif

                            <td>
                                <a href="{{ route('pendidikan_formal.edit', $pendidikan->id) }}" >
                                    <i class="material-icons">edit</i>
                                </a>
                            </td>
                        @endif

                            <td>
                                <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('formal.delete', $pendidikan->id) }}" >
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <i><b>*maksimal 1 Pendidikan Terakhir</b></i>
    </div>
</div>