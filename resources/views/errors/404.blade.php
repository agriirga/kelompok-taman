@extends('adminbsb.main')

@section('content-title', '403-Forbidden')
@section('content-subtitle', '')

@section('content')


<div class="container-fluid">
  <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="card">
              <div class="header">
                  
              </div>

              <div class="body">
                  <div class="row clearfix">
                      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                          <div class="input-group input-group-lg">
                                  <div class="error-page">
                                    <h2 align="center" class="headline text-yellow">Page Not Found - 404</h2>
                                  
                                    <div class="error-content">
                                    <h3 align="center"><i class="fa fa-warning text-yellow"></i> Halaman tidak ditemukan</h3>
                              
                                  </div>
                                  <!-- /.error-content -->
                                </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>



<!-- /.error-page -->
@endsection
