@extends('adminbsb.main')

@section('content')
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
                    <div class="row clearfix">
                        @include('tindak_lanjut._data_tindak_lanjut')
                        @include('tindak_lanjut._history_status')
                       
                        @if($status_dokumen == 2 || $status_dokumen == 5)
                            {{--  bug detected  --}}
                        @elseif($status_dokumen != 2 || $status_dokumen != 5)
                            @include('tindak_lanjut._form_tindak_lanjut')
                        @endif
                    </div>
                   
                </div>
            </div>
        </div>
        <!-- #END# Basic Validation -->
    </div>
    @endsection

    
@section('scripts')
    {!! $html->scripts() !!}
@endsection