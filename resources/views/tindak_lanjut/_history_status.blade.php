<div class="col-xs-12 ol-sm-12 col-md-12 col-lg-12">
    <div class="panel-group" id="panel_group_wbs" role="tablist" aria-multiselectable="true">
        <div class="panel panel-col-blue">
            <div class="panel-heading" role="tab" id="panel_heading_datatable">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="panel_group_datatable" href="#data_dt" aria-expanded="true" aria-controls="collapseOne_17">
                        <i class="material-icons">note_add</i> Histori Status
                    </a>
                </h4>
            </div>
            <div id="data_dt" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="panel_heading_id">
                <div class="table-responsive">
                    {!! $html->table(['class' => 'table-striped', 'width' => '100%']) !!}
                </div>
            </div>
        </div>
    </div>
</div>