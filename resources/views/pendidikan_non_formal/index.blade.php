<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Pendidikan Non Formal : 
            </h2>
        </div>

        <div class="body">
            <div class="row">

                    @if($non_count < 5)
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <p> 
                                {{-- <a class="btn bg-green waves-effect" href="{{ route('t_appointment.create') }}">Add Appointment</a>  --}}
                                <a class="btn bg-green waves-effect" href="{{ route('pendidikan_nonformal.create') }}">Tambah Pendidikan Non Formal</a> 
                            </p>
                        </div>
                    @endif

                    <div class="col-lg-12" >
                    <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Tahun </th>
                            <th scope="col">Nama Training </th>
                            <th scope="col">Nama Institusi </th>
                            <th scope="col">Sertifikat </th>
                            <th scope="col">Lampiran </th>
                            <th scope="col">Ubah </th>
                            <th scope="col">Hapus </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($non as $nonformal)
                    <tr>
                        @if($nonformal == null)
                            <td>
                            
                            </td>

                            <td>
                            
                            </td>
                        @else
                            @if(!is_null($nonformal->tahun))
                                <td>
                                    {!! Carbon\Carbon::parse($nonformal->tahun)->format('Y') !!}
                                </td>
                            @else
                                <td>
                                    -
                                </td>
                            @endif

                            <td>
                                {!! $nonformal->nama_training !!}
                            </td>

                            @if(!is_null($nonformal->institusi))
                                <td>
                                    {!! $nonformal->institusi !!}
                                </td>
                            @else
                                <td>
                                    -
                                </td>
                            @endif

                            @if($nonformal->sertifikat == 1)
                                <td>
                                    Ada
                                </td>
                            @else
                                <td>
                                    Tidak Ada
                                </td>
                            @endif

                            @if(!is_null($nonformal->attachment_id))
                                <td>
                                    <a href="{{ route('non.download', $nonformal->id) }}" >
                                        <i class="material-icons">cloud_download</i>
                                    </a>
                                </td>
                            @else
                                <td>
                                    <i class="material-icons">cloud_download</i>
                                </td>
                            @endif

                            <td>
                                <a href="{{ route('pendidikan_nonformal.edit', $nonformal->id) }}" >
                                    <i class="material-icons">edit</i>
                                </a>
                            </td>
                        @endif
                        
                            <td>
                                <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('non_formal.delete', $nonformal->id) }}" >
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <i><b>*maksimal 5 Pendidikan Non Formal</b></i>
    </div>
</div>