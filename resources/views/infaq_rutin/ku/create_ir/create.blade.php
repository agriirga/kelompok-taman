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
                                <i class="material-icons">library_books</i> Beranda    
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Tambah IR Manual
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {!! Form::open(['url' => route('ku.store_ir_manual'),
                        'method' => 'post','files' => 'true', 'id'=>'form_submit' ]) !!}
                        @include('infaq_rutin.ku.create_ir.form')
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
        
        let total_ir_submit = 0;

        document.querySelector('#form_submit').onsubmit = function(e){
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
                    document.getElementById('form_submit').submit();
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
        //     getCurrency(value)
        //     input.value = value.toLocaleString();
            
        //     let real_var = input.name; 
        //     real_var =real_var.replace("display_", "");;
        //     console.log(real_var);
        //     document.getElementById(real_var).value = str;

        //     calculateSum();
        // }

        function getCurrency(value) {
            var map = new Map();
            let i = 0;
            const currency = [2000, 1000, 500, 200, 100, 50, 20, 10, 5, 2, 1];

            while (value) {
                if (Math.floor(value / currency[i]) != 0) {
                    map.set(currency[i], Math.floor(value / currency[i]));
                    value = value % currency[i];
                }
                i++;
            }

            for (var [key, value] of map) {
                console.log(key + ' = ' + value);
            }
        }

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