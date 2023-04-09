@extends('adminbsb.main') @section('content')
<div class="container-fluid">
    <!-- Basic Validation -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>Tindak Lanjut WBS</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('manage_faq.index') }}">
                                <i class="material-icons">library_books</i> List FAQ
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Data FAQ
                        </li>
                    </ol>
                </div>
                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            {{--  <div class="col-md-3">
                                <p>Pertanyan</p>
                            </div>
                            <div class="col-md-9">
                                <p>: {{ ($question->question) }}</p>
                            </div>  --}}

                            @include('faq._question_data')
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                           @include('faq._list_answer');
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- #END# Basic Validation -->
    </div>
    
    @include('faq._modal_show')


    @endsection 
    
    @section('scripts') 
        {!! $html->scripts() !!} 
        
         @yield('modal_scripts')
        
<script>
    $('#btn_simpan_answer').click(function () {

        var new_answer = $('#new_answer').val();

        if (!new_answer) {
            alert('Mohon isi jawaban');
            return 0;
        }

        $('#jawabanModal').hide();
        $('.modal-backdrop').hide();

        var store_link ="{{route('manage_faq.store_answer',($question->id))}}";
        var redirect_link = "{{route('manage_faq.show',($question->id))}}";

        $.ajax({
            url: store_link,
            data: {
                "_token": "{{ csrf_token() }}",
                "answer": new_answer,
            },

            type: "POST",
            cache : false ,
            
            success: function (success) {
                window.location = redirect_link;
            },
            error: function (data) {s
                //alert("Gagal merubah data");
            }
        });

    });
</script>
    
    @endsection