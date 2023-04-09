<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="panel-group" id="panel_group_form" role="tablist" aria-multiselectable="true">
        <div class="panel panel-col-green">
            <div class="panel-heading" role="tab" id="panel_heading_form">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="panel_group_form" href="#aksi_admin" aria-expanded="true" aria-controls="collapseOne_17">
                        <i class="material-icons">check</i> Tindak Lanjut
                    </a>
                </h4>
            </div>

            <div id="aksi_admin" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="panel_heading_form">
                <div class="panel-body">
                    {!! Form::open(['url' => route('manage_wbs.store_tl',[$wbs_data->id]), 
                        'method' => 'post' , 'id' => 'form_validation']) !!}
                        @include('tindak_lanjut._form') {!! Form::close() !!}
                </div>
            </div>

        </div>
    </div>
</div>