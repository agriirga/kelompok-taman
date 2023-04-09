<div class="col-xs-12 ol-sm-12 col-md-12 col-lg-12">
    <div class="panel-group" id="panel_group_wbs" role="tablist" aria-multiselectable="true">
        <div class="panel panel-col-red">
            <div class="panel-heading" role="tab" id="panel_heading_datatable">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="panel_group_datatable" href="#data_answer" aria-expanded="true" aria-controls="collapseOne_17">
                        <i class="material-icons">question_answer</i> List Jawaban
                    </a>
                </h4>
            </div>
            <div id="data_answer" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="panel_heading_id">
                <div class="panel-body">
                    <a class="btn btn-info" data-toggle="modal" data-target="#jawabanModal" href="#">
                        <i class="glyphicon glyphicon-plus"></i>
                        Tambah Jawaban</a>

                        <br>

                    <div class="table-responsive">
                        {!! $html->table(['class' => 'table-striped', 'width' => '100%']) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal for Add Jawaban --}}
<div class="modal fade" id="jawabanModal" role="dialog">
    <div class="modal-dialog">

        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Tambah Jawaban</h4>
            </div>
            <div class="modal-body">
                <form id="modal_return">
                    <div class="form-group form-float">
                        {{ csrf_field() }}

                        <div class="form-line">
                            {!! Form::label('label_answer', 'Jawaban', ['class'=>'form-label']) !!}
                            {!! Form::textarea('new_anwer', null, ['class'=>'form-control',
                            'id' => 'new_answer']) !!}
                        </div>

                    </div>
                    <button class="btn bg-blue waves-effect" id="btn_simpan_answer" type="button">Simpan</button>

                </form>
            </div>
        </div>

    </div>
</div>