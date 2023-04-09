<div class="col-xs-12 ol-sm-12 col-md-12 col-lg-12">
    <div class="panel-group" id="panel_group_wbs" role="tablist" aria-multiselectable="true">
        <div class="panel panel-col-red">
            <div class="panel-heading" role="tab" id="panel_heading_wbs">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="panel_group_wbs" href="#data_wbs" aria-expanded="true" aria-controls="collapseOne_17">
                        <i class="material-icons">assignment</i> Data Laporan
                    </a>
                </h4>
            </div>
            <div id="data_wbs" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="panel_heading_id">
                <div class="body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active">
                            <a href="#profile_pelapor" data-toggle="tab">
                                <i class="material-icons">face</i> PELAPOR
                            </a>
                        </li>
                        <li role="presentation">
                            <a href="#messages_pelapor" data-toggle="tab">
                                <i class="material-icons">email</i> LAPORAN
                            </a>
                        </li>
                        <li role="presentation">
                            <a href="#attachment_laporan" data-toggle="tab">
                                <i class="material-icons">attach_file</i> FILE LAMPIRAN
                            </a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content">

                        <div role="tabpanel" class="tab-pane fade in active" id="profile_pelapor">
                            <div class="row">
                                <div class="col-md-3">
                                    <p>Nama Pelapor</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->user->name) }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p>Email Pelapor</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->user_email) }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p>Nomor Identitas</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->user->identity_number) }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p>Telepon</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->user->phone) }}</p>
                                </div>
                            </div>
                        </div>

                        <div role="tabpanel" class="tab-pane fade" id="messages_pelapor">
                            <div class="row">
                                <div class="col-md-3">
                                    <p>Kategori Kejadian</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->kategori->deskripsi_kategori) }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p>Nama Terlapor</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->nama_terlapor_1) }} , {{($wbs_data->nama_terlapor_2)}}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p>Waktu Kejadian</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->waktu_kejadian) }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p>Tempat Kejadian</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->tempat_kejadian) }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p>Kronologi</p>
                                </div>
                                <div class="col-md-9">
                                    <p>: {{ ($wbs_data->chronology_description) }}</p>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="attachment_laporan">
                            @foreach($list_path_attachment as $key=>$attachment)
                            <div class="row">

                                <div class="col-md-9">
                                    @if(strpos($attachment, 'uploads') !== false)
                                    <a href="{{env('API_INKA_URL')}}{!! substr($attachment, 1)!!}">{{$real_filenames[$key]}}</a>
                                    @else
                                    <a href="{{ route('download.attachment',[$attachment,$real_filenames[$key]]) }}">
                                        {{$real_filenames[$key]}}</a>
                                    @endif
                                </div>
                            </div>

                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>