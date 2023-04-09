<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIP</th>
            <th>NIK</th>
            <th>Periode</th>
            <th>Tingkat Pendidikan</th>
            <th>Nama Instansi / Sekolah</th>
            <th>Jurusan</th>
            <th>No. Ijasah</th>
            <th>Nilai</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($user as $us)
            <tr>
                <td>{!! $us->name !!}</td>
                <td>{!! $us->nip !!}</td>
                <td>{!! $us->nik !!}</td>
                <td>{!! Carbon\Carbon::parse($us->tgl_lahir) !!}</td>
                {{-- @if($us->jenis_kelamin == 'L')
                    <td>Laki-laki</td>
                @else
                    <td>Perempuan</td>
                @endif
                {{-- <td>{!! $us->status_nikah !!}</td> --}}
                <td>{!! $pendidikan !!}</td>
                {{-- <td>{!! $us->alamat !!}</td>
                <td>{!! $us->kode_pos !!}</td>
                <td>{!! $us->no_telp !!}</td>
                <td>{!! $us->email !!}</td> --}}
            </tr> 
        @endforeach
    </tbody>
</table>