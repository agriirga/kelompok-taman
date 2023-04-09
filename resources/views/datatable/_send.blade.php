{!! Form::model($model, ['url' => $active_url, 'method' => 'get'] ) !!}
{!! Form::button('<i class="material-icons">send</i><span>Terbitkan</span>', array('type' => 'submit', 'class' => 'btn bg-green waves-effect')) !!}
{!! Form::close() !!}