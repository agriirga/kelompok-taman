<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Penguasaan Bahasa Asing : 
            </h2>
        </div>

        <div class="body">
            <div class="row">

                @if($bahasa_count < 5)
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <p> 
                            {{-- <a class="btn bg-green waves-effect" href="{{ route('t_appointment.create') }}">Add Appointment</a>  --}}
                            <a class="btn bg-green waves-effect" href="{{ route('bahasa.create') }}">Tambah Penguasaan Bahasa Asing</a> 
                        </p>
                    </div>
                @endif
                    <div class="col-lg-12" >
                    <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Tahun </th>
                            <th scope="col">Bahasa </th>
                            <th scope="col">Sertifikat </th>
                            <th scope="col">Skor </th>
                            <th scope="col">Keterangan </th>
                            <th scope="col">Lampiran </th>
                            <th scope="col">Ubah </th>
                            <th scope="col">Hapus </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($bahasa as $b)
                    <tr>
                        @if($b == null)
                            <td>
                            
                            </td>

                            <td>
                            
                            </td>
                        @else
                            @if(!is_null($b->tahun))
                                <td>
                                    {!! Carbon\Carbon::parse($b->tahun)->format('Y') !!}
                                </td>
                            @else
                                <td>
                                    -
                                </td>
                            @endif

                            <td>
                                {!! $b->nama_bahasa !!}
                            </td>

                        @if($b->sertifikat == 1)
                            <td>
                                Ada
                            </td>
                        @else
                            <td>
                                Tidak Ada
                            </td>
                        @endif

                            @if(!is_null($b->skor))
                                <td>
                                    {!! $b->skor !!}
                                </td>
                            @else
                                <td>
                                    -
                                </td>
                            @endif

                            @if(!is_null($b->keterangan))
                                <td>
                                    {!! $b->keterangan !!}
                                </td>
                            @else
                                <td>
                                    -
                                </td>
                            @endif

                            @if(!is_null($b->attachment_id))
                                <td>
                                    <a href="{{ route('bahasa.download', $b->id) }}" >
                                        <i class="material-icons">cloud_download</i>
                                    </a>
                                </td>
                            @else
                                <td>
                                    <i class="material-icons">cloud_download</i>
                                </td>
                            @endif

                            <td>
                                <a href="{{ route('bahasa.edit', $b->id) }}" >
                                    <i class="material-icons">edit</i>
                                </a>
                            </td>
                        @endif

                            <td>
                                <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('bahasa.delete', $b->id) }}" >
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <i><b>*maksimal 5 Bahasa Asing</b></i>
    </div>
</div>