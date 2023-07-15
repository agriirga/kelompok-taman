@extends('adminbsb.main')

@section('content')
<!-- @php $group = 'import'; $page = 't_kategori'; @endphp -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Daftar Akun Jamaah Kelompok Taman
                    </h2>
                    <ol class="breadcrumb">
                        <li class="active">
                            <i class="material-icons">library_books</i> Daftar Akun Jamaah Kelompok Taman
                        </li>
                    </ol>
                </div>

                <div class="body">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <p>
                                <a class="btn btn-success btn-circle-lg waves-effect waves-circle waves-float" 
                                    href="{{ route('sa.akun.create') }}">
                                    <i class="material-icons">add</i>
                                </a> 
                            </p> 
                            
                              
                            <div class="table-responsive">
                                {!! $dataTable->table(['class' => 'table-striped', 'width' => '100%', true]) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
       {!! $dataTable->scripts() !!}

    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }


        if ('{{ session('success') }}' !== '') {
            console.log('Form submitted successfully');

            if ( window.history.replaceState ) {
                window.history.replaceState( null, null, window.location.href );
            }
        }


    </script>
@endsection