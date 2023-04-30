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
                        @include('infaq_rutin.mobile_list_container')
                    </div>

                    <div class="fab-container">
                        <div class="fab" onclick="window.location.href = '{{ route('infaq_rutin.create') }}';">+</div>
                    </div>
                </div>
                

                
            </div>
    </html>

@endsection
