@extends('layouts.master_mail')

@section('content')
    <h1>Sistem Whistle Blowing PT INKA (Persero)</h1>
    <br>
    <h3>{!! $pesan !!}</h3>

    @if($response->count() > 0)
    <h3><b>Tindak Lanjut Laporan:</b><h3>
        @foreach($response as $resp)
            <hr>
            Status Dokumen : {!! $resp->doc_status->description!!}<br>
            Tanggal : {!! \Carbon\Carbon::parse($resp->created_at)->toDateString() !!}<br>
            Keterangan : {!! $resp->description!!}<br>
            
        @endforeach
    @endif

    <hr>
    
    <h4> Anda akan mendapatkan info melalui email terkait laporan ini <br>
    Terima Kasih atas laporan anda <h4> 
        <h4><i>Email dihasilkan otomatis oleh sistem, mohon tidak membalas email ini</i><h4>
   
@endsection