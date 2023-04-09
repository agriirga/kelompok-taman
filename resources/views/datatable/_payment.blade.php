{!! Form::model($model, ['url' => $payment_url, 'method' => 'get'] ) !!}
{!! Form::button('<i class="material-icons">payment</i><span>Pembayaran</span>', array('type' => 'submit', 'class' => 'btn bg-blue waves-effect')) !!}
{!! Form::close() !!}