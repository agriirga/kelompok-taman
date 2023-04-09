

<div class="modal fade" id="editAnswerModal" role="dialog">
    <div class="modal-dialog">

        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Edit Jawaban</h4>
            </div>
            <div class="modal-body">
                <form id="modal_answer">
                    <div class="form-group form-float">
                        {{ csrf_field() }}
                        <label for="answer_id" id="answer_id" hidden></label>

                        <div class="form-line">
                            {!! Form::label('new_answer', 'Jawaban', ['class'=>'form-label']) !!} 
                            {!! Form::textarea('new_answer', null, ['class'=>'form-control',
                            'id' => 'update_answer']) !!}
                        </div>

                    </div>
                    <button class="btn bg-blue waves-effect" id="btn_update_answer" type="button">Simpan</button>

                </form>
            </div>
        </div>

    </div>
</div>

@section('modal_scripts')

<script>

    function fun_edit_a(id) {
        
        $("label[for='answer_id']").html(id);

        var link = "{{url('/get_answer')}}";
        link = link + '/' + id;

        $.ajax({
            url: link,
            type: "GET",
            cache: false,
            success: function (data) {
                //alert(data['answer']);
                document.getElementById("update_answer").value = data['answer']
            },
            error: function (data) {
                alert("Gagal mengambil data Jawaban");
            }
        });

    }

    $('#btn_update_answer').click(function () {
        
        var update_answer = $('#update_answer').val();

        if (!update_answer) {
            alert('Mohon isi jawaban');
            return 0;
        }

        var id = $('#answer_id').text();
        
        $('#editAnswerModal').hide();
        $('.modal-backdrop').hide();

        var update_link = "/manage_faq/update_answer" + "/" + id; 
        var redirect_link = "/manage_faq" + "/" +{{ $question->id }};

        $.ajax({
            url: update_link,
            data: {
                "_token": "{{ csrf_token() }}",
                "update_answer": update_answer,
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