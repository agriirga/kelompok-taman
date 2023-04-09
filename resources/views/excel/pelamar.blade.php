<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIP</th>
            <th>NIK</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Usia</th>
            <th>Jenis Kelamin</th>
            <th>Status</th>
            <th>Agama</th>
            <th>Alamat</th>
            {{-- <th>Kode Pos</th> --}}
            <th>Nomor Telepon</th>
            <th>E-mail</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($user as $us)
            <tr>
                <td>{!! $us->name !!}</td>
                <td>{!! $us->nip !!}</td>
                <td>{!! $us->nik !!}</td>
                <td>{!! $us->tempat_lahir !!}</td>
                <td>{!! $us->tgl_lahir !!}</td>
                <td>{!! Carbon\Carbon::now()->diffInYears(Carbon\Carbon::parse($us->tgl_lahir)) !!}</td>
                @if($us->jenis_kelamin == 'L')
                    <td>Laki-laki</td>
                @else
                    <td>Perempuan</td>
                @endif
                <td>{!! $us->status_nikah !!}</td>
                <td>{!! $us->agama !!}</td>
                <td>{!! $us->alamat !!}</td>
                {{-- <td>{!! $us->kode_pos !!}</td> --}}
                <td>{!! $us->no_telp !!}</td>
                <td>{!! $us->email !!}</td>
            </tr>
        @endforeach
        
    </tbody>
</table>