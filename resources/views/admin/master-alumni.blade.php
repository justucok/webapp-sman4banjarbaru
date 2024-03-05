@extends('layout.admin-dashboard')

@section('content')
<div id="layoutSidenav_content">
    <main>
        <!-- Card Start -->
        <div class="col-12 col-md-6 col-lg-4 mt-3 p-4">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Jumlah Alumni</h5>
                        <p class="card-text">80</p>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-check2-circle text-success" viewBox="0 0 16 16">
                            <path
                                d="M13.354 4.646a.5.5 0 0 0-.708 0L7 10.293 3.354 6.646a.5.5 0 1 0-.708.708l4 4a.5.5 0 0 0 .708 0l6-6a.5.5 0 0 0 0-.708z" />
                            <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM1 8a7 7 0 1 1 14 0A7 7 0 0 1 1 8z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card End -->
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-2">
                    <a class="btn btn-primary btn-sm m-1" href="master event.html" role="button">+ Tambah
                        Alumni</a>
                </div>
                <div class="col-6">
                      @include('shared.search-bar')
                </div>
            </div>
        </div>
        <div class="container-fluid border rounded m-4">
            <div class="row align-items-start ">
                <div class="col">
                    <div class="container my-2">
                        @include('shared.filter-bar')
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">NIS</th>
                                <th scope="col">NAMA</th>
                                <th scope="col">NO WHATSAPPS</th>
                                <th scope="col">PEKERJAAN</th>
                                <th scope="col">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td scope="row">1</td>
                                <td>206</td>
                                <td>Abel</td>
                                <td>087700236323</td>
                                <td>
                                    <button type="button" class="btn" btn-toggle>Lihat</button>
                                    <button type="button" class="btn" btn-toggle>Edit</button>
                                    <button type="button" class="btn btn-toggle text-danger">Hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">2</td>
                                <td>Jacob</td>
                                <td>Mark</td>
                                <td>Mark</td>
                                <td>
                                    <button type="button" class="btn" btn-toggle>Lihat</button>
                                    <button type="button" class="btn" btn-toggle>Edit</button>
                                    <button type="button" class="btn btn-toggle text-danger">Hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td scope="row">3</td>
                                <td>Mark</td>
                                <td>Mark</td>
                                <td>Mark</td>
                                <td>
                                    <button type="button" class="btn" btn-toggle>Lihat</button>
                                    <button type="button" class="btn" btn-toggle>Edit</button>
                                    <button type="button" class="btn btn-toggle text-danger">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection