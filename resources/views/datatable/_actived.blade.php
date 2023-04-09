{!! Form::model($model, ['url' => $active_url, 'method' => 'get', 'class' => 'form-inline js-confirm', 'data-confirm' => $confirm_message] ) !!}
{!! Form::button('<i class="material-icons">done</i><span> </span>', array('type' => 'submit', 'class' => 'btn bg-green waves-effect btn-circle-lg')) !!}
{!! Form::close() !!}