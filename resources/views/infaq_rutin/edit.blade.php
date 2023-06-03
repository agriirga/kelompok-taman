@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Ubah IR</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('infaq_rutin.index') }}">
                                <i class="material-icons">library_books</i> IR Saya    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Ubah IR
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::model(null, ['url' => route('infaq_rutin.update',$ir->id),
                        'method' => 'put','id'=>'form_edit']) !!}
                        @include('infaq_rutin.form_edit')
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

        function loadData(){
            var display_ir = document.getElementById('display_ir');
            display_ir.value= "{{$ir_detail["IR"]}}";
            getChange(display_ir);
            
            var display_seperempat_ir = document.getElementById('display_seperempat_ir');
            display_seperempat_ir.value= "{{$ir_detail["1/4 IR"]}}";
            getChange(display_seperempat_ir);

            var display_jimpitan = document.getElementById('display_jimpitan');
            display_jimpitan.value= "{{$ir_detail["JIMPITAN"]}}";
            getChange(display_jimpitan);

            var display_siar2_sdit = document.getElementById('display_siar2_sdit');
            display_siar2_sdit.value= "{{$ir_detail["SIAR-SIAR SDIT"]}}";
            getChange(display_siar2_sdit);

            var display_organisasi = document.getElementById('display_organisasi');
            display_organisasi.value= "{{$ir_detail["ORGANISASI"]}}";
            getChange(display_organisasi);

            var display_dhuafa = document.getElementById('display_dhuafa');
            display_dhuafa.value= "{{$ir_detail["DHUAFA"]}}";
            getChange(display_dhuafa);

            // display_pembinaan_generus

            var display_pembinaan_generus = document.getElementById('display_pembinaan_generus');
            display_pembinaan_generus.value= "{{$ir_detail["Pembinaan Generus"]}}";
            getChange(display_pembinaan_generus);

            //display_bata_merah

            var display_bata_merah = document.getElementById('display_bata_merah');
            display_bata_merah.value= "{{$ir_detail["BATA MERAH"]}}";
            getChange(display_bata_merah);

            // display_beras_pondok
            var display_beras_pondok = document.getElementById('display_beras_pondok');
            display_beras_pondok.value= "{{$ir_detail["BERAS PONDOK"]}}";
            getChange(display_beras_pondok);

            // display_sodaqoh_kegiatan

            var display_sodaqoh_kegiatan = document.getElementById('display_sodaqoh_kegiatan');
            display_sodaqoh_kegiatan.value= "{{$ir_detail["SODAQOH KEGIATAN"]}}";
            getChange(display_sodaqoh_kegiatan);

            // display_ckm

            var display_ckm = document.getElementById('display_ckm');
            display_ckm.value= "{{$ir_detail["CKM"]}}";
            getChange(display_ckm);

            // display_peramutan_masjid

            var display_peramutan_masjid = document.getElementById('display_peramutan_masjid');
            display_peramutan_masjid.value= "{{$ir_detail["PERAMUTAN MASJID"]}}";
            getChange(display_peramutan_masjid);

            // display_infaq_daerah
            var display_infaq_daerah = document.getElementById('display_infaq_daerah');
            display_infaq_daerah.value= "{{$ir_detail["INFAQ DAERAH"]}}";
            getChange(display_infaq_daerah);

            // display_infaq_desa

            var display_infaq_desa = document.getElementById('display_infaq_desa');
            display_infaq_desa.value= "{{$ir_detail["INFAQ DESA"]}}";
            getChange(display_infaq_desa);

            // display_jariyah_daerah

            var display_jariyah_daerah = document.getElementById('display_jariyah_daerah');
            display_jariyah_daerah.value= "{{$ir_detail["JARIYAH DAERAH"]}}";
            getChange(display_jariyah_daerah);

            // display_jariyah_desa

            var display_jariyah_desa = document.getElementById('display_jariyah_desa');
            display_jariyah_desa.value= "{{$ir_detail["JARIYAH DESA"]}}";
            getChange(display_jariyah_desa);

            // display_jariyah_kelompok

            var display_jariyah_kelompok = document.getElementById('display_jariyah_kelompok');
            display_jariyah_kelompok.value= "{{$ir_detail["JARIYAH KELOMPOK"]}}";
            getChange(display_jariyah_kelompok);


           
            
            
            
            
            
            // document.getElementsByName('display_jariyah_kelompok')[0].value = {{number_format($ir->detail[16]->jumlah,0,'.',',')}};
        }
        
        let total_ir_submit = 0;
        window.onload = loadData();

        document.querySelector('#form_edit').onsubmit = function(e){
            e.preventDefault();
            swal({
                title: "Total IR : " + total_ir_submit, 
                text: "Apakah anda yakin mengirim IR ini ?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'IYA, kirim IR ini ',
                cancelButtonText: "TIDAK",
                closeOnConfirm: false,
                closeOnCancel: false
            },
            function(isConfirm){

                if (isConfirm){
                    // swal("Shortlisted!", "Candidates are successfully shortlisted!", "success");
                    document.getElementById('form_edit').submit();
                    return true;
                } else {
                    // swal.closeOnCancel();
                    swal("DIBATALKAN", "Anda dapat melanjutkan pengisian DRAFT ini", "warning");
                    // e.preventDefault();
                    // return false;
                }
            });
        };
        
        // function getCurrency(value) {
        //     // console.clear();
        //     var map = new Map();
        //     let i = 0;
        //     const currency = [2000,1000,500, 200, 100, 50, 20, 10, 5, 2, 1];
        //     //loop unitll value 0
        //     while (value) {
        //         //if divide in non-zero add in map
        //         if (Math.floor(value / currency[i])  != 0) {
        //         map.set(currency[i],Math.floor( value / currency[i]));
        //         //update value using mod
        //         value = value % currency[i];
        //         }
        //         i++;
        //     }
            
        //     // debugger;
        //     for (var [key, value] of map) {
        //         console.log(key + ' = ' + value);
        //     }
        // }

        // function getChange(input) {
        //     // input.addEventListener("keyup", getChange);
        //     console.log(input);
        //     // 48 - 57 (0-9)
        //     var str1 = input.value;
        //     if (
        //         str1[str1.length - 1].charCodeAt() < 48 ||
        //         str1[str1.length - 1].charCodeAt() > 57
        //     ) {
        //         input.value = str1.substring(0, str1.length - 1);
        //         return;
        //     }

        //     // t.replace(/,/g,'')
        //     let str = input.value.replace(/,/g, "");

        //     let value = +str;
        //     getCurrency(value);
        //     input.value = value.toLocaleString();
            
        //     let real_var = input.name; 
        //     real_var =real_var.replace("display_", "");;
        //     console.log(real_var);
        //     document.getElementById(real_var).value = str;

        //     calculateSum();
        // }

        // function getCurrency(value) {
        //     var map = new Map();
        //     let i = 0;
        //     const currency = [2000, 1000, 500, 200, 100, 50, 20, 10, 5, 2, 1];

        //     while (value) {
        //         if (Math.floor(value / currency[i]) != 0) {
        //             map.set(currency[i], Math.floor(value / currency[i]));
        //             value = value % currency[i];
        //         }
        //         i++;
        //     }

        //     for (var [key, value] of map) {
        //         console.log(key + ' = ' + value);
        //     }
        // }


        function formatNumberWithCommas(number) {
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function getChange(input) {
            var str = input.value.replace(/,/g, "");
            var value = parseFloat(str);

            if (isNaN(value)) {
                input.value = "";
            } else {
                input.value = formatNumberWithCommas(value);
                // getCurrency(value);
            }

            let real_var = input.name.replace("display_", "");
            document.getElementById(real_var).value = str;

            calculateSum();
        }

      function calculateSum() {
        var ir = parseInt(document.getElementById("ir").value);
        var seperempat_ir = parseInt(document.getElementById("seperempat_ir").value);
        var siar2_sdit = parseInt(document.getElementById("siar2_sdit").value);
        var jimpitan = parseInt(document.getElementById("jimpitan").value);
        
        var organisasi = parseInt(document.getElementById("organisasi").value);
        var dhuafa = parseInt(document.getElementById("dhuafa").value);
        var beras_pondok = parseInt(document.getElementById("beras_pondok").value);
        var bata_merah = parseInt(document.getElementById("bata_merah").value);
        var pembinaan_generus = parseInt(document.getElementById("pembinaan_generus").value);
        var sodaqoh_kegiatan = parseInt(document.getElementById("sodaqoh_kegiatan").value);
        var ckm = parseInt(document.getElementById("ckm").value);
        var peramutan_masjid = parseInt(document.getElementById("peramutan_masjid").value);
       
        var infaq_desa = parseInt(document.getElementById("infaq_desa").value);
        var infaq_daerah = parseInt(document.getElementById("infaq_daerah").value);
        
        var jariyah_desa = parseInt(document.getElementById("jariyah_desa").value);
        var jariyah_daerah = parseInt(document.getElementById("jariyah_daerah").value);
        var jariyah_kelompok = parseInt(document.getElementById("jariyah_kelompok").value);
        

        if (isNaN(jariyah_daerah)) {
            jariyah_daerah = 0;
        } 

        if (isNaN(jariyah_desa)) {
            jariyah_desa = 0;
        }

        if (isNaN(jariyah_kelompok)) {
            jariyah_kelompok = 0;
        } 

        if (isNaN(infaq_desa)) {
            infaq_desa = 0;
        }
        
        if (isNaN(infaq_daerah)) {
            infaq_daerah = 0;
        }

        if (isNaN(ckm)) {
            jatah_dapur = 0;
        }

        if (isNaN(peramutan_masjid)) {
            peramutan_masjid = 0;
        } 

        if (isNaN(sodaqoh_kegiatan)) {
            sodaqoh_kegiatan = 0;
        }
        
        if (isNaN(pembinaan_generus)) {
            pembinaan_generus = 0;
        }

        if (isNaN(bata_merah)) {
            bata_merah = 0;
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

        if (isNaN(organisasi)) {
            organisasi = 0;
        }

        var totalAmount =  ir+seperempat_ir + siar2_sdit + jimpitan +  dhuafa 
            + organisasi + pembinaan_generus + beras_pondok+bata_merah
            + sodaqoh_kegiatan  +ckm + peramutan_masjid 
            + infaq_daerah + infaq_desa + jariyah_daerah+ jariyah_desa+jariyah_kelompok;
        console.log(totalAmount);

        totalAmount = parseInt( totalAmount ).toLocaleString();
        total_ir_submit = totalAmount;
        
        document.getElementById("total_amount").value = totalAmount;
      }
    </script>
@endsection