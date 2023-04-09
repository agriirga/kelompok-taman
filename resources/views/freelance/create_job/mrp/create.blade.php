
{!! Form::open(['url' => route('freelance_job.koreksi_mrp',[$job->id]),
    'method' => 'post','files' => 'true']) !!}
    @include('freelance.create_job.mrp.form')
{!! Form::close() !!}
  