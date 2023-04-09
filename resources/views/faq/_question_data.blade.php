<div class="col-xs-12 ol-sm-12 col-md-12 col-lg-12">
    <div class="panel-group" id="panel_group_question" role="tablist" aria-multiselectable="true">
        <div class="panel panel-col-green">
            <div class="panel-heading" role="tab" id="panel_heading_question">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="panel_group_question" href="#data_question" aria-expanded="true" aria-controls="collapseOne_17">
                        <i class="material-icons">question_answer</i> Pertanyaan
                    </a>
                </h4>
            </div>
            <div id="data_question" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="panel_heading_id">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p>Pertanyan</p>
                        </div>
                        <div class="col-md-9">
                            <p>: {{ ($question->question) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>