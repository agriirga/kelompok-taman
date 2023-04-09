<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Pengalaman Kerja : 
            </h2>
        </div>

        <div class="body">
            <div class="row">

                    @if($kerja_count < 5)
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <p> 
                                {{-- <a class="btn bg-green waves-effect" href="{{ route('t_appointment.create') }}">Add Appointment</a>  --}}
                                <a class="btn bg-green waves-effect" href="{{ route('kerja.create') }}">Tambah Pengalaman Kerja </a> 
                            </p>
                        </div>
                    @endif
                    
                    <div class="col-lg-12" >
                    <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Tahun </th>
                            <th scope="col">Posisi </th>
                            <th scope="col">Penghasilan </th>
                            <th scope="col">Jobdesc </th>
                            <th scope="col">lampiran </th>
                            <th scope="col">Ubah </th>
                            <th scope="col">Hapus </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($kerja as $work)
                    <tr>
                        @if($work == null)
                            <td>
                            
                            </td>

                            <td>
                            
                            </td>
                        @else
                            <td>
                                {!! Carbon\Carbon::parse($work->tahun)->format('Y') !!} - {!! Carbon\Carbon::parse($work->tahun_sampai)->format('Y') !!}
                            </td>

                            <td>
                                {!! $work->posisi !!}
                            </td>

                            <td>
                                {!! $work->penghasilan !!}
                            </td>

                            <td>
                                {!! $work->jobdesc !!}
                            </td>

                            @if(!is_null($work->attachment_id))
                                <td>
                                    <a href="{{ route('work.download', $work->id) }}" >
                                        <i class="material-icons">cloud_download</i>
                                    </a>
                                </td>
                            @else
                                <td>
                                    <i class="material-icons">cloud_download</i>
                                </td>
                            @endif

                            <td>
                                <a href="{{ route('kerja.edit', $work->id) }}" >
                                    <i class="material-icons">edit</i>
                                </a>
                            </td>
                        @endif

                            <td>
                                <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('kerja.delete', $work->id) }}" >
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <i><b>*maksimal 5 Pengalaman Kerja</b></i>
    </div>
</div>