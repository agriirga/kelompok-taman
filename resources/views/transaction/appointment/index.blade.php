@extends('adminbsb.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        List of Appointments
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">library_books</i>  List of Appointments
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            {{--  <p> <a class="btn bg-green waves-effect" href="{{ route('oka.create') }}">Tambah Oka</a> </p>  --}}

                            {{-- <a class="btn btn-info" data-toggle="modal" data-target="#pertanyaanModal" href="{{route('t_appointment.create')}}">
                                <i class="glyphicon glyphicon-plus"></i>
                                Add Appointment</a> --}}
                                <p> 
                                    <a class="btn bg-green waves-effect" href="{{ route('t_appointment.create') }}">Add Appointment</a> 
                                    {{-- <a class="btn bg-green waves-effect" href="{{ route('m_division.createDivision') }}">Tambah Data</a>  --}}
                                </p>
                                
                                

                            <div class="table-responsive">
                                {!! $dataTable->table(['class' => 'table-striped', 'width' => '100%']) !!}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal for Add Pertanyaan --}}
                {{-- <div class="modal fade" id="pertanyaanModal" role="dialog">
                    <div class="modal-dialog">

                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Add Appointment</h4>
                            </div>
                            <div class="modal-body">
                                <form id="modal_return">
                                    <div class="form-group form-float">
                                    {{ csrf_field() }}
                             
                                        <div class="form-line">
                                            {!! Form::label('label_question', ' ', ['class'=>'form-label']) !!} 
                                            
                                            {!! Form::date('date', null, ['class'=>'form-control', 'id' => 'date'])!!}
                                            {!! Form::textarea('new_question', null, ['class'=>'form-control', 'id' => 'new_question'])!!}
                                        </div>

                                    </div>
                                    <button class="btn bg-blue waves-effect" id="btn_simpan_question" type="button">Simpan</button>

                                </form>
                            </div>
                        </div>

                    </div>
                </div> --}}

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    {!! $dataTable->scripts() !!}
@endsection