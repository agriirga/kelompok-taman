@extends('adminbsb.main')

@section('content')

<!DOCTYPE html>
    <html>
        <head>
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 0;
                }
                

                .list-item {
                    margin: 10px;
                    padding: 10px;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    display: flex;
                    justify-content: space-between;
                }

                .list-item-title {
                    font-weight: bold;
                    font-size: 18px;
                    margin-bottom: 5px;
                }

                .list-item-description {
                    font-size: 16px;
                    color: #666;
                }

                .list-item-buttons {
                    display: flex;
                    align-items: center;
                }

                .list-item-buttons button {
                    margin-left: 10px;
                }

                    

                .fab-container {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    z-index: 10;
                    text-align: center;
                }
                .fab {
                    width: 60px;
                    height: 60px;
                    line-height: 60px;
                    border-radius: 50%;
                    background-color: #007bff;
                    color: #fff;
                    font-size: 24px;
                    font-weight: bold;
                    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
                    transition: transform 0.2s ease;
                }
                .fab:hover {
                    transform: scale(1.1);
                    cursor: pointer;
                }
                .pagination {
                    display: flex;
                    justify-content: center;
                    margin-top: 20px;
                }
                .pagination a {
                    color: #007bff;
                    font-size: 18px;
                    font-weight: bold;
                    margin: 0 10px;
                    text-decoration: none;
                }
                .pagination a:hover {
                    text-decoration: underline;
                }
                .pagination .active {
                    color: #fff;
                    background-color: #007bff;
                    padding: 5px 10px;
                    border-radius: 5px;
                }
                .action-button {
                    position: absolute;
                    top: 5px;
                    right: 5px;
                }
                .edit-button {
                    background-color: #007bff;
                    color: #fff;
                    padding: 5px 10px;
                    border-radius: 5px;
                    cursor: pointer;
                }
                .delete-button {
                    background-color: #dc3545;
                    color: #fff;
                    padding: 5px 10px;
                    border-radius: 5px;
                    cursor: pointer;
                }
                .view-button {
                    background-color: #28a745;
                    color: #fff;
                    padding: 5px 10px;
                    border-radius: 5px;
                    cursor: pointer;
                }
            </style>
        </head>
        {{-- <body> --}}
            <div class="container-fluid">

                <div class="card">
                    <div class="header">
                        <h2>
                            IR Saya
                        </h2>
                        <ol class="breadcrumb">
                            <li class="active">
                                <i class="material-icons">library_books</i> IR Saya
                            </li>
                        </ol>
                    </div>
    
                    <div class="body">
                        <div class="list-container">
                            @php
                                // $items = ['Item 1', 'Item 2', 'Item 3', 'Item 4', 'Item 5', 'Item 6', 'Item 7', 'Item 8', 'Item 9', 'Item 10', 'Item 11', 'Item 12'];
                                $items = $data;
                                $perPage = 10;
                                $page = isset($_GET['page']) ? $_GET['page'] : 1;
                                $totalPages = ceil(count($items) / $perPage);
                                $startIndex = ($page - 1) * $perPage;
                                $endIndex = $startIndex + $perPage - 1;
                            @endphp
                            @for ($i = $startIndex; $i <= $endIndex; $i++)
                                @if (isset($items[$i]))
                                    
                                    <div class="list-item">
                                        <div>
                                            <h2 class="list-item-title">{{ $items[$i]->month->nama_bulan .' - ' . $items[$i]->tahun}}</h2>
                                            <p class="list-item-description">{{ number_format($items[$i]->jumlah_total , 0 , '.' , ',' ) }}</p>
                                        </div>
                                        <div class="list-item-buttons">
                                            @if($items[$i]->status_id === 0)
                                               <a href="{{ route('infaq_rutin.edit', $items[$i]->id) }}" class="btn btn-primary btn-sm"><i class="material-icons">mode_edit</i>
                                               </a>
            
                                               <a href="{{ route('infaq_rutin.edit_delete', $items[$i]->id) }}" class="btn btn-danger btn-sm" style="margin-left: 10px;"><i class="material-icons">delete</i>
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
                                    <a href="?page={{ $page - 1 }}">Prev</a>
                                @endif
                                @for ($i = 1; $i <= $totalPages; $i++)
                                    @if ($i == $page)
                                        <span class="active">{{ $i }}</span>
                                    @else
                                        <a href="?page={{ $i }}">{{ $i }}</a>
                                    @endif
                                @endfor
                                @if ($page < $totalPages)
                                    <a href="?page={{ $page + 1 }}">Next</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="fab-container">
                        <div class="fab" onclick="window.location.href = '{{ route('infaq_rutin.create') }}';">+</div>
                    </div>
                </div>
                

                
            </div>
    </html>

@endsection
