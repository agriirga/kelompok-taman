{!! Form::model($model, ['url' => $show_url, 'method' => 'get'] ) !!}
{!! Form::button('<i class="material-icons">visibility</i>', array('type' => 'submit', 'class' => 'btn bg-info waves-effect')) !!}
{!! Form::close() !!}