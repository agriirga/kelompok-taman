{!! Form::model($model, ['url' => $show_url, 'method' => 'get'] ) !!}
{!! Form::button('<i class="material-icons">qr_code</i><span>Tampilkan</span>', array('type' => 'submit', 'class' => 'btn bg-green waves-effect')) !!}
{!! Form::close() !!}