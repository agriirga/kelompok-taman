@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Tambah IR</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('infaq_rutin.index') }}">
                                <i class="material-icons">library_books</i> IR Saya    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Tambah IR
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('infaq_rutin.store'),
                        'method' => 'post','files' => 'true' ]) !!}
                        @include('infaq_rutin.form')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Basic Validation -->
</div>
@endsection


@section('scripts')
    <script>

       
            
        
        function getCurrency(value) {
            // console.clear();
            var map = new Map();
            let i = 0;
            const currency = [2000,1000,500, 200, 100, 50, 20, 10, 5, 2, 1];
            //loop unitll value 0
            while (value) {
                //if divide in non-zero add in map
                if (Math.floor(value / currency[i])  != 0) {
                map.set(currency[i],Math.floor( value / currency[i]));
                //update value using mod
                value = value % currency[i];
                }
                i++;
            }
            
            // debugger;
            for (var [key, value] of map) {
                console.log(key + ' = ' + value);
            }
        }

        function getChange(input) {
            // input.addEventListener("keyup", getChange);
            console.log(input);
            // 48 - 57 (0-9)
            var str1 = input.value;
            if (
                str1[str1.length - 1].charCodeAt() < 48 ||
                str1[str1.length - 1].charCodeAt() > 57
            ) {
                input.value = str1.substring(0, str1.length - 1);
                return;
            }

            // t.replace(/,/g,'')
            let str = input.value.replace(/,/g, "");

            let value = +str;
            getCurrency(value)
            input.value = value.toLocaleString();
            
            let real_var = input.name; 
            real_var =real_var.replace("display_", "");;
            console.log(real_var);
            document.getElementById(real_var).value = str;

            calculateSum();
        }

            


      function calculateSum() {
        var infaq_kelompok = parseInt(document.getElementById("infaq_kelompok").value);
        var infaq_desa = parseInt(document.getElementById("infaq_desa").value);
        var infaq_daerah = parseInt(document.getElementById("infaq_daerah").value);
        var dhuafa = parseInt(document.getElementById("dhuafa").value);
        var beras_pondok = parseInt(document.getElementById("beras_pondok").value);
        var siar2_sdit = parseInt(document.getElementById("siar2_sdit").value);
        var jimpitan = parseInt(document.getElementById("jimpitan").value);
        var seperempat_ir = parseInt(document.getElementById("seperempat_ir").value);
        var ir = parseInt(document.getElementById("ir").value);
        var sodaqoh_daerah_desa_kelompok = parseInt(document.getElementById("sodaqoh_kegiatan").value);
        var jatah_daerah = parseInt(document.getElementById("jatah_daerah").value);
        var dpp_ldii_jatim = parseInt(document.getElementById("dpp_ldii_jatim").value);
        
        var sepeda_motor = parseInt(document.getElementById("sepeda_motor").value);
        // var thr = parseInt(document.getElementById("thr").value);
        var jatah_dapur = parseInt(document.getElementById("jatah_dapur").value);
        // var nuansa = parseInt(document.getElementById("nuansa").value);
        var jatah_desa = parseInt(document.getElementById("jatah_desa").value);

        var anak_yatim = parseInt(document.getElementById("anak_yatim").value);
        var ppg = parseInt(document.getElementById("ppg").value);
        var bata_merah = parseInt(document.getElementById("bata_merah").value);
        var beras_pondok = parseInt(document.getElementById("beras_pondok").value);
        

        if (isNaN(jatah_daerah)) {
            jatah_daerah = 0;
        } 

        if (isNaN(dpp_ldii_jatim)) {
            dpp_ldii_jatim = 0;
        } 

        if (isNaN(sepeda_motor)) {
            sepeda_motor = 0;
        }
        
        // if (isNaN(thr)) {
        //     thr = 0;
        // }

        if (isNaN(jatah_dapur)) {
            jatah_dapur = 0;
        }

        // if (isNaN(nuansa)) {
        //     nuansa = 0;
        // } 

        if (isNaN(jatah_desa)) {
            jatah_desa = 0;
        }
        
        if (isNaN(infaq_desa)) {
            infaq_desa = 0;
        }

        if (isNaN(dhuafa)) {
            dhuafa = 0;
        }

        if (isNaN(beras_pondok)) {
            beras_pondok = 0;
        }

        if (isNaN(siar2_sdit)) {
            siar2_sdit = 0;
        }

        if (isNaN(jimpitan)) {
            jimpitan = 0;
        }

        if (isNaN(seperempat_ir)) {
            seperempat_ir = 0;
        }

        if (isNaN(ir)) {
            ir = 0;
        }

        if (isNaN(anak_yatim)) {
            anak_yatim = 0;
        }

        if (isNaN(ppg)) {
            ppg = 0;
        }

        if (isNaN(bata_merah)) {
            bata_merah = 0;
        }

        if (isNaN(beras_pondok)) {
            beras_pondok = 0;
        }

        

        if (isNaN(sodaqoh_daerah_desa_kelompok)) {
            sodaqoh_daerah_desa_kelompok = 0;
        }
        
        var totalAmount = infaq_kelompok + infaq_desa + infaq_daerah + dhuafa  + 
            siar2_sdit + jimpitan + seperempat_ir+ ir + sodaqoh_daerah_desa_kelompok + dpp_ldii_jatim+  jatah_daerah + 
            sepeda_motor +jatah_dapur + jatah_desa + anak_yatim + ppg + bata_merah + beras_pondok;
        console.log(totalAmount);

        totalAmount =parseInt( totalAmount ).toLocaleString();
        
        document.getElementById("total_amount").value = totalAmount;
      }
    </script>
@endsection