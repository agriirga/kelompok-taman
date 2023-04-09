<div class="col-lg-12 col-md-6 col-sm-6 col-xs-6">
    <div class="card">
        <div class="header">
            <h2>Data Pekerjaan</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="{{ route('freelance_job.index') }}">
                        <i class="material-icons">library_books</i> Daftar Pekerjaan
                    </a>
                </li>
                <li class="active">
                    <i class="material-icons">library_books</i> Detail Pekerjaan
                </li>
            </ol>
        </div>
        <div class="body">
            
            @include('freelance.job_header.show_header')
            
            @include('freelance.job_detail.job_button')
        
        </div>
    </div>
</div>