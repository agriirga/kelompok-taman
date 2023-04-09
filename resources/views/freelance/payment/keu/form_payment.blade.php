

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
        <div class="header">
            <h2> Data Pembayaran</h2>
            
        </div>
        <div class="body">
            <div class="row">            
                {!! Form::open(['url' => route('keu.store_payment', $job_done->id),
                            'method' => 'post','files' => 'true']) !!} 
                    @include('freelance.payment.keu._form')
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>