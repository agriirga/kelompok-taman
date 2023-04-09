{!! Form::model($model, ['url' => $edit_url, 'method' => 'get'] ) !!}
{!! Form::button('<i class="material-icons">mode_edit</i><span> </span>', array('type' => 'submit', 'class' => 'btn bg-orange waves-effect btn-circle-lg')) !!}
{!! Form::close() !!}