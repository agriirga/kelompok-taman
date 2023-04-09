


<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2>Data Form Kontrak</h2>
        </div>
        <div class="body">

            <div class="row">
                {!! Form::open(['url' => route('mrp_kontrak.store_contract',[$job->id]),
                    'method' => 'post','files' => 'true']) !!}
                    @include('freelance.create_contract.mrp.form')
                {!! Form::close() !!}

            </div>
        </div>
    </div>
</div>