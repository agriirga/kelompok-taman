<div class="col-lg-12" style="margin-top: -7px;">
    <div class="card">
        <div class="header">
            <h2>
                Data TTD : 
            </h2>
        </div>

        <div class="body">
            <div class="row">
                <div class="col-lg-12 col-m-12 " >
                    <dl class="dl-horizontal dl-small m-b-0 font-14">
                        <dt>Freelancer :</dt>
                        <dd>{!! $ttd_freelancer !!}</dd><br>
                        
                        <dt>User :</dt>
                        <dd>{!! $ttd_user !!}</dd><br>
                        
                        <dt>MRP :</dt>
                        <dd>{!! $ttd_mrp !!}</dd><br>
                        
                        <dt>Cetak Dokumen</dt>
                        <dd>
                            <p> <a class="btn bg-green waves-effect" href="{{ route('mrp.show_bapp',$bapp->id) }}">Cetak</a> </p>
                        <dd>
                    </dl>
                </div>
                   
                
                
            </div>
        </div>
    </div>
</div>