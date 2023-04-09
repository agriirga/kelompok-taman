{!! Form::model($model, ['url' => $approve_url, 'method' => 'get', 'class' => 'form-inline js-confirm', 'data-confirm' => $confirm_message] ) !!} 
{{-- {!! Form::button('<i class="material-icons">delete</i><span>Delete</span>', array('class' => 'btn bg-red waves-effect', 'data-type' => 'confirm')) !!} --}}
{!! Form::button('<i class="material-icons">done_outline</i><span>Approve</span>', array('type' => 'submit', 'class' => 'btn bg-green waves-effect')) !!}
{!! Form::close() !!}