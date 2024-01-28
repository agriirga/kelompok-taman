<div class="list-container">
    @php
        // $items = ['Item 1', 'Item 2', 'Item 3', 'Item 4', 'Item 5', 'Item 6', 'Item 7', 'Item 8', 'Item 9', 'Item 10', 'Item 11', 'Item 12'];
        $items = $data;
        $perPage = 5;
        $page = isset($_GET['page']) ? $_GET['page'] : 1;
        $totalPages = ceil(count($items) / $perPage);
        $startIndex = ($page - 1) * $perPage;
        $endIndex = $startIndex + $perPage - 1;
    @endphp
    @for ($i = $startIndex; $i <= $endIndex; $i++)
        @if (isset($items[$i]))
            
            <div class="list-item">
                <div>
                    <h2 class="list-item-title">{{ $items[$i]->month->nama_bulan .' - ' . $items[$i]->tahun }} </h2>
                    <p class="list-item-description">{{ number_format($items[$i]->jumlah_total , 0 , '.' , ',' ) ." (" . $items[$i]->status->nama_status . ")" }}</p>
                </div>
                <div class="list-item-buttons">
                    @if($items[$i]->status_id == 0)
                       
                       <a href="javascript:void(0);" 
                            {{-- onclick="return ('Apakah anda yakin akan menghapus {{$items[$i]->month->nama_bulan .' - ' . $items[$i]->tahun}} ?') " --}}
                            onclick="confirmDelete({{$items[$i]->id}})"
                            class="btn btn-danger btn-sm" style="margin-left: 10px;"><i class="material-icons">delete</i>
                       </a>

                       &ensp;


                       <a href="{{ route('infaq_rutin.edit', $items[$i]->id) }}" class="btn btn-warning btn-sm"><i class="material-icons">mode_edit</i>
                       
                        </a>

                        &ensp;

                        
                        <a href="{{ route('infaq_rutin.show', $items[$i]->id) }}" class="btn btn-info btn-sm"><i class="material-icons">visibility</i>
                        </a>

                    </a>
         
                    @else
                         <a href="{{ route('infaq_rutin.show', $items[$i]->id) }}" class="btn btn-info btn-sm"><i class="material-icons">visibility</i>
                         </a>
                    @endif
                </div>
            </div>
            

         
        @endif
    @endfor
    <div class="pagination">
        @if ($page > 1)
            <a href="?page={{ $page - 1 }}">Hal. Sebelumnya</a>
        @endif
        @for ($i = 1; $i <= $totalPages; $i++)
            @if ($i == $page)
                <span class="active">{{ $i }}</span>
            @else
                <a href="?page={{ $i }}">{{ $i }}</a>
            @endif
        @endfor
        @if ($page < $totalPages)
            <a href="?page={{ $page + 1 }}">Hal. Selanjutnya</a>
        @endif
    </div>
</div>

@section('scripts')
<script>

    function confirmDelete(id){
               
        swal({
            title: "APAKAH ANDA YAKIN ?",
            text: "ANDA TIDAK DAPAT MENGEMBALIKAN DRAFT INI"  ,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "YA, HAPUS DRAFT INI !!",
            allowOutsideClick: true,
            closeOnConfirm: false
        }, function (result) {
            if(result)
                window.location.href = '{{url('/infaq_rutin_edit_delete')}}/'+id;
           
            
        });
                        
    }


</script>
@endsection