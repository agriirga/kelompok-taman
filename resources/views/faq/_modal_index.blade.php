<div class="modal fade" id="editQuestionModal" role="dialog">
    <div class="modal-dialog">

        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Edit Pertanyaan</h4>
            </div>
            <div class="modal-body">
                <form id="modal_question">
                    <div class="form-group form-float">
                        {{ csrf_field() }}
                        <label for="question_id" id="question_id" hidden></label>

                        <div class="form-line">
                            {!! Form::label('new_question', 'Pertanyaan', ['class'=>'form-label']) !!} {!! Form::textarea('new_question', null, ['class'=>'form-control',
                            'id' => 'update_question']) !!}
                        </div>

                    </div>
                    <button class="btn bg-blue waves-effect" id="btn_update_question" type="button">Simpan</button>

                </form>
            </div>
        </div>

    </div>
</div>



@section('modal_scripts')

<script>
    function fun_edit_q(id) {
        $("label[for='question_id']").html(id);

        var link = "{{url('/get_question')}}";
        link = link + '/' + id;

        $.ajax({
            url: link,
            type: "GET",
            cache: false,
            success: function (data) {

                document.getElementById("update_question").value = data['question']
            },
            error: function (data) {
                alert("Gagal mengambil data Pertanyaan");
            }
        });

    }

    $('#btn_update_question').click(function () {
        var update_question = $('#update_question').val();

        if (!update_question) {
            alert('Mohon isi pertanyaan');
            return 0;
        }

        var id = $('#question_id').text();
        
        $('#editQuestionModal').hide();
        $('.modal-backdrop').hide();

        var update_link = 'manage_faq' + '/' + id;
        
        var redirect_link = "{{route('manage_faq.index')}}";
        $.ajax({
            url: update_link,
            data: {
                "_token": "{{ csrf_token() }}",
                "update_question": update_question,
            },

            type: "PUT",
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