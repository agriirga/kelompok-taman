@extends('adminbsb.main') @section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Data Saran
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">library_books</i> Data FAQ
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                           
                            <a class="btn btn-info" data-toggle="modal" data-target="#pertanyaanModal" href="#">
                                <i class="glyphicon glyphicon-plus"></i>
                                Tambah Pertanyaan</a>

                            <div class="table-responsive">
                                {!! $html->table(['class' => 'table-striped', 'width' => '100%']) !!}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal for Add Pertanyaan --}}
                <div class="modal fade" id="pertanyaanModal" role="dialog">
                    <div class="modal-dialog">

                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Tambah Pertanyaan</h4>
                            </div>
                            <div class="modal-body">
                                <form id="modal_return">
                                    <div class="form-group form-float">
                                    {{ csrf_field() }}
                             
                                        <div class="form-line">
                                            {!! Form::label('labal_question', 'Pertanyaan', ['class'=>'form-label']) !!} 
                                            {!! Form::textarea('new_question', null, ['class'=>'form-control', 'id' => 'new_question'])
                                            !!}
                                        </div>

                                    </div>
                                    <button class="btn bg-blue waves-effect" id="btn_simpan_question" type="button">Simpan</button>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
    
    @include('faq._modal_index')

</div>
@endsection 

@section('scripts')

{!! $html->scripts() !!}

@yield('modal_scripts')

<script>
    $('#btn_simpan_question').click(function () {

        var new_question = $('#new_question').val();

        if (!new_question) {
            alert('Mohon isi pertanyaan');
            return 0;
        }

        $('#pertanyaanModal').hide();
        $('.modal-backdrop').hide();

        var store_link ="{{route('manage_faq.store')}}";
        var redirect_link = "{{route('manage_faq.index')}}";

        $.ajax({
            url: store_link,
            data: {
                "_token": "{{ csrf_token() }}",
                "question": new_question,
            },

            type: "POST",
            cache : false ,
            
            success: function (success) {
                //$('#dataTable').data.reload();

                // redirect page via ajax
                window.location = redirect_link;
            },
            error: function (data) {s
                //alert("Gagal merubah data");
            }
        });

    });
</script>

@yield('modal_scripts')

@endsection