<!DOCTYPE html>
<html>
<head>
    <title>CV Karyawan</title>
    <link rel="stylesheet" href="{{ asset('/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <style>
        .jarak {
        width:210px; 
        height:20px;
        }

        .tab{
        width:10px;
        height:15px;
        }

        .head{
        height:5px;
        }

        .titik_koma{
            width:5px;
            height:25px;
        }

        .border{
            border: 1px solid black;
        }

        .spasi{
            width:5px;
        }

        th{
            text-decoration: underline;
        }

        table{
            page-break-after:auto;
            font-family: Arial, Helvetica, sans-serif;
        }

        tr{
            page-break-inside:avoid; 
            page-break-after:auto
        }

        thead{
            display:table-header-group;
        }

        tfoot{
            display:table-footer-group;
        }

        body.background{
            /* background-image: url(http://2.bp.blogspot.com/-KMSDl2_DGxs/TwWlynTg7RI/AAAAAAAAAEk/5MwMn21BGPg/s1600/logoinka.JPG); */
            opacity : 0.1;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            /* background-image: url("/adminbsb/images/logofixbg.png"); */
            border: solid;
        }
        div.breakNow { 
            page-break-inside:avoid; 
            page-break-after:always; 
        }

    </style>
</head>

<body class="background">
    <div>
        <table style="width:100%; height:30px">
            <tr>
                <td style="width:20">
                    <img src="{{ public_path().'/adminbsb/images/inka.png' }}" width="300%" alt="" align="right">
                </td>
            </tr>
        </table>

        <table style="width:100%;">
            <tr>
                <td> <br><br> </td>
            </tr>
            <tr>
                <td style="width:5;"></td>
                <td colspan="4" style="width:75; text-align:left">
                    <b style="font-size:30px">{{ $user->name }}</b> 
                    <br> 
                    <b style="font-size:20px">{{ $user->nip }}</b>
                    <br><br>
                    <b style="font-size:15px">{{ $user->nik }}</b>
                </td>

                @if(!is_null($foto))
                    <td style="width:20; text-align:left;">
                        <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($foto->attachment->file_location)) }}" width="300%" alt="">
                    </td>
                @endif
            </tr>
    
            <tr>
                <td></td>
                <td colspan="4" class="jarak"> </td>
            </tr>
        </table>

        <table style="width:100%;">
            <tr>
                <td colspan="7" > <br> </td>
            </tr>
            <tr>
                <td class="titik_koma"> </td>
                <td style="text-align:left; width:10;"> 
                    <img src="{{ public_path().'/adminbsb/images/id-card.png' }}" width="170%" alt="">
                </td>
                <td class="titik_koma"> </td>
                <td colspan="4">
                <b>    
                {{ $user->tempat_lahir }}, {{ Carbon\Carbon::parse($user->tgl_lahir)->format('d-m-Y') }} / 
                @if($user->jenis_kelamin == 'L')
                     Laki-laki  /
                @else
                     Perempuan /
                @endif

                {{ $age }} TAHUN
                </b>
                </td>
            </tr>
        </table>

        <table style="width:100%;">
            <tr>
                <td class="titik_koma"> </td>
                <td style="text-align:left; width:10;"> 
                    <img src="{{ public_path().'/adminbsb/images/engagement-ring.png' }}" width="170%" alt="">
                </td>
                <td class="titik_koma"> </td>
                <td colspan="4"><b>{{ $user->status_nikah }} / 
                {{ $user->agama }}
                </b></td>
            </tr>
        </table>

        <table style="width:100%;">
            <tr>
                <td class="titik_koma"> </td>
                <td style="text-align:left; width:10;"> 
                    <img src="{{ public_path().'/adminbsb/images/447031.png' }}" width="170%" alt="">
                </td>
                <td class="titik_koma"> </td>
                <td colspan="4"><b>{{ $user->alamat }} / 
                {{ $user->kode_pos }}
                </b></td>
            </tr>
        </table>

        <table style="width:100%;">
            <tr>
                <td class="titik_koma"> </td>
                <td style="text-align:left; width:10;"> 
                    <img src="{{ public_path().'/adminbsb/images/smartphone-call.png' }}" width="170%" alt="">
                </td>
                <td class="titik_koma"> </td>
                <td colspan="4"><b>{{ $user->no_telp }}</b></td>
            </tr>
        </table>
        <br><br>

        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <th style="text-align:left"> PENDIDIKAN</th>
            </tr>
            <tr>
                <th style="height:10px"> </th>
            </tr>
            @if(!is_null($pendidikan))
                <tr style="text-align:center; vertical-align:top; font-size:12px">
                    <th> Mulai - Selesai </th>
                    <th> Tingkat Pendidikan </th>
                    <th> Nama Institusi </th>
                    <th> Jurusan </th>
                    <th> No. Ijasah </th>
                    <th> Nilai </th>
                </tr>
                <tr>
                    <th class="head"> </th>
                </tr>
            
                @foreach($pendidikan as $edu => $value)
                    <tr style="text-align:center; vertical-align:top; font-size:12px">
                        
                        <td style="width:50; height:15;"> 
                            {{ Carbon\Carbon::parse($value->periode_awal)->format('Y') }} - {{ Carbon\Carbon::parse($value->periode_akhir)->format('Y') }}
                        </td>
            
                        <td style="width:86;">
                            {!! $value->tingkat_pendidikan !!}
                        </td>
                        <td style="width:120;">
                            {!! $value->sekolah !!}
                        </td>
                        <td style="width:130;">
                            {!! $value->jurusan !!}
                        </td>
                        <td style="width:50;">
                            {!! $value->no_ijasah !!}
                        </td>
                        <td style="width:70;">
                            {!! $value->nilai !!}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td><b><i> - </i></b></td>
                </tr>
            @endif
            <br>
        </table>

        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <th colspan="2" style="text-align:left"> BAHASA ASING</th>
            </tr>
            <tr>
                <th style="height:10px"> </th>
            </tr>
            @if(!is_null($bahasa))
                <tr style="text-align:center; vertical-align:top; font-size:12px">
                    <th> Tahun </th>
                    <th> Bahasa </th>
                    <th> Skor </th>
                    <th> Keterangan </th>
                </tr>
                <tr>
                    <th class="head"> </th>
                </tr>
            
                @foreach($bahasa as $bhs => $value)
                    <tr style="text-align:center; vertical-align:top; font-size:12px">
                        
                        <td style="width:50; height:15;"> 
                            {{ Carbon\Carbon::parse($value->tahun)->format('Y') }}
                        </td>
            
                        <td style="width:86;">
                            {!! $value->nama_bahasa !!}
                        </td>
                        <td style="width:80;">
                            {!! $value->skor !!}
                        </td>
                        <td style="width:150;">
                            {!! $value->keterangan !!}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td><b><i> - </i></b></td>
                </tr>
            @endif
            <br>
        </table>

        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <th colspan="2" style="text-align:left"> PENDIDIKAN NON FORMAL</th>
            </tr>
            <tr>
                <th style="height:10px"> </th>
            </tr>
            @if(!is_null($non))
                <tr style="text-align:center; vertical-align:top; font-size:12px">
                    <th> Tahun </th>
                    <th> Nama Training </th>
                    <th> Nama Institusi </th>
                </tr>
                <tr>
                    <th class="head"> </th>
                </tr>
            
                @foreach($non as $bhs => $value)
                    <tr style="text-align:center; vertical-align:top; font-size:12px">
                        
                        <td style="width:50; height:15;"> 
                            {{ Carbon\Carbon::parse($value->tahun)->format('Y') }}
                        </td>
            
                        <td style="width:86;">
                            {!! $value->nama_training !!}
                        </td>
                        <td style="width:80;">
                            {!! $value->institusi !!}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td><b><i> - </i></b></td>
                </tr>
            @endif
            <br>
        </table>

        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <th colspan="3" style="text-align:left"> PENGALAMAN ORGANISASI</th>
            </tr>
            <tr>
                <th style="height:10px"> </th>
            </tr>
            @if(!is_null($organisasi))
                <tr style="text-align:center; vertical-align:top; font-size:12px">
                    <th> Tahun </th>
                    <th> Organisasi </th>
                    <th> Posisi </th>
                    <th> Uraian Tugas </th>
                </tr>
                <tr>
                    <th class="head"> </th>
                </tr>
            
                @foreach($organisasi as $org => $value)
                    <tr style="text-align:center; vertical-align:top; font-size:12px">
                        
                        <td style="width:50; height:15;"> 
                            {{ Carbon\Carbon::parse($value->tahun)->format('Y') }}
                        </td>
            
                        <td style="width:50;">
                            {!! $value->nama_organisasi !!}
                        </td>
                        <td style="width:80;">
                            {!! $value->posisi !!}
                        </td>
                        <td style="width:180; text-align:left">
                            {!! $value->uraian_tugas !!}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td><b><i> - </i></b></td>
                </tr>
            @endif
            <br>
        </table>

        <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <th colspan="3" style="text-align:left"> PENGALAMAN KERJA</th>
                </tr>
            
                <tr>
                    <th style="height:10px"> </th>
                </tr>
            
                @if(!is_null($kerja))
                    <thead>
                        <tr style="text-align:center; vertical-align:top; font-size:12px">
                            <th> Tahun </th>
                            <th> Posisi </th>
                            <th> Jobdesc </th>
                        </tr>
                        <tr>
                            <th class="head"> </th>
                        </tr>
                    </thead>
                
                    <tfoot>
                        @foreach($kerja as $krj => $value)
                            <tr style="text-align:center; vertical-align:top; font-size:12px">
                                
                                <td style="width:50; height:15;"> 
                                    {{ Carbon\Carbon::parse($value->tahun)->format('Y') }}
                                </td>
                    
                                <td style="width:50;">
                                    {!! $value->posisi !!}
                                </td>
                                <td style="width:260; text-align:left">
                                    {!! $value->jobdesc !!}
                                </td>
                            </tr>
                        @endforeach
                    </tfoot>
                @else
                    <tr>
                        <td><b><i> - </i></b></td>
                    </tr>
                @endif
            <br>
        </table>

        @if(!is_null($ktp))
            <div class="breakNow">
                <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($ktp->attachment->file_location)) }}" width="100%" alt="">
            </div>
        @endif

        @if(!is_null($rekomendasi))
            <div class="breakNow">
                <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($rekomendasi->attachment->file_location)) }}" width="100%" alt="">
            </div>
        @endif

        @if(!is_null($pakta))
            <div class="breakNow">
                <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($pakta->attachment->file_location)) }}" width="100%" alt="">
            </div>
        @endif

        @if(!is_null($pernyataan))
            <div class="breakNow">
                <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($pernyataan->attachment->file_location)) }}" width="100%" alt="">
            </div>
        @endif
        
        @if($pendidikan->count() >= 1)
            <div class="breakNow">
                @foreach($pendidikan as $pend => $value)
                    <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($value->attachment->file_location)) }}" width="100%" alt="">
                @endforeach
            </div>
        @endif
        
        @if($bahasa->count() >= 1)
            <div class="breakNow">
                @foreach($bahasa as $pend => $value)
                    <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($value->attachment->file_location)) }}" width="100%" alt="">
                @endforeach
            </div>
        @endif

        @if($non->count() >= 1)
            <div class="breakNow">
                @foreach($non as $pend => $value)
                    <img src="data:image/jpeg;base64,{{base64_encode(Storage::get($value->attachment->file_location)) }}" width="100%" alt="">
                @endforeach
            </div>
        @endif

    </div>
</body>

</html>