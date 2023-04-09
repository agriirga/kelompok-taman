{!! Form::model($model, ['url' => $verif_url, 'method' => 'get'] ) !!}
{!! Form::button('<i class="material-icons">find_in_page</i><span> </span>', array('type' => 'submit', 'class' => 'btn bg-green waves-effect btn-circle-lg')) !!}
{!! Form::close() !!}