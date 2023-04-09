<!DOCTYPE html>
<html>
    <head>
        <title>BAPP</title>
        <link rel="stylesheet" href="{{ asset('/font-awesome-4.7.0/css/font-awesome.min.css') }}">
        <style>
            .header_left{
                border-left: 1px solid black; 
                border-top: 1px solid black; 
                border-bottom: 1px solid black;
                width: 24%;
            }

            .header_right{
                border-right: 1px solid black; 
                border-top: 1px solid black; 
                border-bottom: 1px solid black;
                width: 24%;
            }

            .table_header{
                border-collapse: collapse; 
                font-size: 8.5pt; 
                width: 100%; 
                height:30px; 
                font-weight: bold; 
                margin-left:10px; 
                margin-right:10px
            }

            .table_pekerjaan{
                border: 1px solid black; 
                border-collapse: collapse; 
                font-size: 8.5pt; 
                width: 100%; 
                height:30px; 
                font-weight: bold; 
                margin-left:10px; 
                margin-right:10px;
            }

            .border_right_bottom{
                border-right: 1px solid black; 
                border-bottom: 1px solid black;
                width: 50%;
            }

            .border_left_bottom{
                border-left: 1px solid black; 
                border-bottom: 1px solid black;
                width: 50%;
            }

            .border_right{
                border-right: 1px solid black;
            }

            .tab{
                width : 1%;
            }
        </style>
    </head>

    <body>
        <div style="border:1px solid black;">
            <table style="width:100%; height:30px">
                <tr>
                    <td style="width:30">
                        <img src="{{ public_path().'/adminbsb/images/inka.png' }}" width="300%" alt="" align="right">
                    </td>
                </tr>
            </table>
            <table style="width:100%; height:30px">
                <tr>
                    <td style="width:30; text-align:center">
                        <h3>BERITA ACARA PENYELESAIAN PEKERJAAN <br> (BAPP)
                        
                        </h3>
                    </td>
                </tr>
            </table>
            
            {{-- <table style="border: 1px solid black; border-collapse: collapse; font-size: 8.5pt; width: 100%; height:30px; font-weight: bold; margin-left:10px; margin-right:10px;"> --}}
            <table class="table_header">
                <tr>
                    {{-- <td>&nbsp;</td> --}}
                    <td class="header_left"> Nomor BAPP </td>
                    <td class="header_right"> : {{ $bapp->bapp_number}} </td>
                    <td class="tab"> </td>
                    <td class="header_left"> Tanggal PO </td>
                    <td class="header_right"> : {{$bapp->job->request_date->format('d-m-Y')}}</td>
                </tr>

                <tr>
                    <td class="header_left"> Tanggal Cetak BAPP </td>
                    <td class="header_right"> : {{$bapp->bapp_date->format('d-m-Y')}} </td>
                    <td class="tab"> </td>
                    <td class="header_left"> Tanggal Terima </td>
                    <td class="header_right"> : {{$bapp->job_review->updated_at->format('d-m-Y')}} </td>
                </tr>

                <tr>
                    <td class="header_left"> Nomor PO </td>
                    <td class="header_right"> : {{$bapp->job->job_code}} </td>
                    <td class="tab"> </td>
                    <td class="header_left"> FREELANCER </td>
                    <td class="header_right"> : {{$freelancer->user->name}} </td>
                </tr>
            </table>

            <table class="table_header">
                <tr>
                    <td>
                        Tahap pekerjaan yang telah diselesaikan
                    </td>
                </tr>
            </table>

            <table class="table_pekerjaan">
                <tr>
                    <td colspan="2" class="border_right_bottom">Diisi oleh pengawas extern </td>
                    <td colspan="2" class="border_left_bottom">Diisi oleh pengawas intern </td>
                </tr>
                
                <tr>
                    <td colspan="2" class="border_right_bottom">  
                        
                        <p> Rincian pekerjaan sebagai berikut :  </p>
                        {{-- <p> ISIAN PEKERJAAN <br> --}}
                            <p>{{$bapp->job_dtl->description}}</p>
                            <p>    JUMLAH PEKERJAAN : {{$bapp->job_dtl->quantity}}</p>
                            <p>    JUMLAH OK : {{$bapp->job_review->qty_ok}}</p>
                            
                            @for($i=0;$i<30;$i++)
                                <br>
                            @endfor
                        </p>
                    </td>
                    <td colspan="2" class="border_left_bottom"> 
                      
                        
                        <p> Rincian pekerjaan sebagai berikut : </p>
                        <p>{{$bapp->job_dtl->description}}</p>
                        <p>    JUMLAH PEKERJAAN : {{$bapp->job_dtl->quantity}}</p>
                        <p>    JUMLAH OK : {{$bapp->job_review->qty_ok}}</p>
                        
                        </p>

                        @for($i=0;$i<30;$i++)
                            <br>
                        @endfor
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="border_right" style="text-align:center"> FREELANCER </td>
                    <td class="border_right" style="text-align:center"> {{$bapp->deskripsi_jabatan}} </td>
                    @if(!is_null($bapp->job->div_code))
                        <td class="border_right" style="text-align:center"> {{$bapp->job->div_code}} </td>
                    @else
                        <td class="border_right" style="text-align:center"> PEMBERI KERJA </td>
                    @endif
                </tr>
                <tr>
                    <td colspan="2" class="border_right"  style="border: 1px solid black; text-indent: 5px; text-align: center; font-weight: bold;"> 
                        <br>
                        <br>
                        <br>
                        @if($bapp->job_review->submit_user_ok_at)
                            <img src="data:image/png;base64,
                            {{-- {{ base64_encode(QrCode::size(50)->margin(0)->generate($freelancer->user->name.'/'.$bapp->job_review->submit_user_ok_at))}}">  --}}
                            {{ base64_encode(QrCode::size(50)->margin(0)->generate($ttd_freelancer))}}"> 
                        @else
                            <img src="data:image/png;base64,
                            {{-- {{ base64_encode(QrCode::size(50)->margin(0)->generate($freelancer->user->name))}}">  --}}
                            {{ base64_encode(QrCode::size(50)->margin(0)->generate($ttd_freelancer))}}">
                        @endif
                        <br>
                        <br>
                        <br>
                    </td>
                   

                    <td  style="border: 1px solid black; text-indent: 5px; text-align: center; font-weight: bold;">  
                        {{-- <img src="data:image/png;base64,{!! base64_encode(QrCode::size(50)->margin(0)->generate($bapp->nama_pejabat_mrp.'/'.$bapp->bapp_date))!!}">  --}}
                        <img src="data:image/png;base64,{!! base64_encode(QrCode::size(50)->margin(0)->generate($ttd_mrp))!!}"> 
                       
                    </td>

                    <td  style="border: 1px solid black; text-indent: 5px; text-align: center; font-weight: bold;">  
                        @if($bapp->job_review->review_ok_at)
                            {{-- <img src="data:image/png;base64,{!! base64_encode(QrCode::size(50)->margin(0)->generate($bapp->job->user->name.'/'.$bapp->job_review->review_ok_at))!!}">  --}}
                            <img src="data:image/png;base64,{!! base64_encode(QrCode::size(50)->margin(0)->generate($ttd_user))!!}"> 
                       
                        @else
                            {{-- <img src="data:image/png;base64,{!! base64_encode(QrCode::size(50)->margin(0)->generate($bapp->job->user->name))!!}">  --}}
                            <img src="data:image/png;base64,{!! base64_encode(QrCode::size(50)->margin(0)->generate($ttd_user))!!}"> 
                        @endif
                    </td>

                    
                </tr>
                <tr>
                    <td colspan="2" class="border_right" style="text-align:center"> {{ $freelancer->user->name}} </td>
                    <td class="border_right" style="text-align:center"> {{$bapp->nama_pejabat_mrp}} </td>
                    <td class="border_right" style="text-align:center"> {{$bapp->job->user->name}} </td>
                </tr>
            </table>
            <br>
        </div>
    </body>
</html>