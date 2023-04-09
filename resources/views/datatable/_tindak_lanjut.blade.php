{!! Form::model($model, ['url' => $tl_url, 'method' => 'get'] ) !!}
{!! Form::button('<i class="material-icons">note_add</i><span>Tindak Lanjut</span>', array('type' => 'submit', 'class' => 'btn bg-orange waves-effect')) !!}
{!! Form::close() !!}