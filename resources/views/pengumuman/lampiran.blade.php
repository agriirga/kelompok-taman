<div class="box-header">
    <h4 class="box-title">Lampiran</h4>
</div>
<div class="box-body">
    <div class="row">
        <table class="table table-striped">
            <thead class="thead-light">
                <tr>
                    <th scope="col">Unduh </th>
                    <th scope="col">Hapus </th>
                </tr>
            </thead>
            <tbody>
                @if(!is_null($lampiran))
                    @foreach ($lampiran as $lamp)
                        @if(!is_null($lamp->file_location))
                            <tr>
                                <td>
                                    <a href="{{ route('download.pengumuman', $lamp->id) }}" >
                                        {{-- <i class="material-icons">cloud_download</i> --}}
                                        {!!
                                            $lamp->getFileName()
                                        !!}
                                    </a>
                                </td>
                        
                                <td>
                                    <a onclick="return confirm('Yakin akan menghapus?')" href="{{ route('delete.pengumuman', $lamp->id) }}" >
                                        <i class="material-icons">delete</i>
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @else
                            <td>
                                <i class="material-icons">cloud_download</i>
                            </td>
                        @endif
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>