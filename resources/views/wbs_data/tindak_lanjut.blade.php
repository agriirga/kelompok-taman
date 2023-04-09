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
                            <a href="{{ route('manage_wbs.index') }}">
                                <i class="material-icons">library_books</i> Data WBS
                            </a>
                        </li>
                        <li class="active">
                            <i class="material-icons">library_books</i> Tindak Lanjut WBS
                        </li>
                    </ol>
                </div>
                <div class="body">
                    {{--  <div class="row clearfix">
                        <div class="col-xs-12 ol-sm-12 col-md-12 col-lg-12">
                            <div class="panel-group" id="panel_group_user" role="tablist" aria-multiselectable="true">
                                <div class="panel panel-col-red">
                                    <div class="panel-heading" role="tab" id="panel_heading_user">
                                        <h4 class="panel-title">
                                            <a role="button" data-toggle="collapse" data-parent="panel_group_user" href="#data_user" aria-expanded="true" aria-controls="collapseOne_17">
                                                <i class="material-icons">account_circle</i> Data Pelapor
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="data_user" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="panel_heading_user">
                                        <div class="panel-body">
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
                                    </div>
                                </div>
                            </div>
                        </div>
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
                                        <div class="panel-body">

                                            <div class="row">
                                                <div class="col-md-3">
                                                    <p>Judul</p>
                                                </div>
                                                <div class="col-md-9">
                                                    <p>: {{ ($wbs_data->judul) }}</p>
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
                                    </div>
                                </div>
                            </div>
                        </div>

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
                                            {!! Form::open(['url' => route('manage_wbs.store_tl',[$wbs_data->id]), 'method' => 'post' , 'id' => 'form_validation']) !!} @include('wbs_data._form_tindak_lanjut')
                                            {!! Form::close() !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>  --}}
                 
                </div>

            </div>

        </div>
    </div>
</div>
<!-- #END# Basic Validation -->
</div>
@endsection