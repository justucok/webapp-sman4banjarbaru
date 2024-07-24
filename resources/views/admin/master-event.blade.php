@extends('layout.admin-dashboard')

@section('content')
    <div id="layoutSidenav_content">
        <main>
            {{-- Flash Message --}}
            <div class="container px-4">
                @include('shared.flash-message')
            </div>
            {{-- End Flash Message --}}
            <!-- Card Start -->
            <div class="container mx-auto align-item-center justify-center">
                <div class="row py-2">
                    <div class="col-12 col-md-6 col-lg-4 mt-3 p-4">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Event Tersedia</h5>
                                    <p class="card-text">{{ $events->count() }}</p>
                                </div>
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-check2-circle text-success" viewBox="0 0 16 16">
                                        <path
                                            d="M13.354 4.646a.5.5 0 0 0-.708 0L7 10.293 3.354 6.646a.5.5 0 1 0-.708.708l4 4a.5.5 0 0 0 .708 0l6-6a.5.5 0 0 0 0-.708z" />
                                        <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM1 8a7 7 0 1 1 14 0A7 7 0 0 1 1 8z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 mt-3 p-4">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Job Fair Tersedia</h5>
                                    <p class="card-text">{{ $events->count() }}</p>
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
                    <div class="col-12 col-md-6 col-lg-4 mt-3 p-4">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Beasiswa Tersedia</h5>
                                    <p class="card-text">{{ $events->count() }}</p>
                                </div>
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-check2-circle text-success" viewBox="0 0 16 16">
                                        <path
                                            d="M13.354 4.646a.5.5 0 0 0-.708 0L7 10.293 3.354 6.646a.5.5 0 1 0-.708.708l4 4a.5.5 0 0 0 .708 0l6-6a.5.5 0 0 0 0-.708z" />
                                        <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM1 8a7 7 0 1 1 14 0A7 7 0 0 1 1 8z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card End -->
            <div class="container-fluid px-4">
                <div class="row">
                    {{-- add button --}}
                    {{-- <div class="col-2">
                        <a class="btn btn-primary btn-sm m-1" href="{{ route('events.create') }}" role="button">+ Tambah
                            Event</a>
                    </div> --}}
                    {{-- end add button --}}
                    {{-- search bar --}}
                    <div class="col-6">
                        <form class="d-flex" action="{{ route('events.index') }}" method="GET" role="search">
                            <input class="form-control me-2" type="search" placeholder="Search" name="search"
                                aria-label="Search">
                            <button class="btn btn-outline-secondary" type="submit">Search</button>
                        </form>
                    </div>
                    {{-- end search bar --}}
                </div>
            </div>
            {{-- download button --}}
            <div class="container-fluid my-2">
                <div class="row">
                    <div class="col ps-4">
                        <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                            <input type="checkbox-event" class="btn-check" id="btncheck1" autocomplete="off">
                            <label class="btn btn-outline-primary btn-sm" for="btncheck1">Event</label>

                            <input type="checkbox-jobfair" class="btn-check" id="btncheck2" autocomplete="off">
                            <label class="btn btn-outline-primary btn-sm" for="btncheck2">Jobfair</label>

                            <input type="checkbox-beasiswa" class="btn-check" id="btncheck3" autocomplete="off">
                            <label class="btn btn-outline-primary btn-sm" for="btncheck3">Beasiswa</label>
                          </div>
                    </div>
                    <div class="col">

                    </div>
                    <div class="col pe-4 text-end ">
                        <a class="btn btn-primary btn-sm" target="blank" href="{{ route('events.show') }}">Download</a>
                    </div>
                </div>
            </div>
            {{-- end download button --}}
            {{-- start table --}}
            <div class="container-fluid">
                <div class="row align-items-start p-4">
                    {{-- <div class=" border rounded col">
                     <div class="container my-2">
                    @include('shared.filter-button')
                </div> --}}
                {{-- table event --}}
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">TANGGAL</th>
                                <th scope="col">NAMA EVENT</th>
                                <th scope="col">LOKASI</th>
                                <th scope="col">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $event)
                                <tr>
                                    <th scope="row">{{ $event->id }}</th>
                                    <td>{{ $event->event_date }}</td>
                                    <td>{{ $event->event_name }}</td>
                                    <td>{{ $event->location }}</td>
                                    <td>
                                        <a class="btn" href="{{ route('events.edit', $event->id) }}">Edit</a>
                                        <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-toggle text-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">NAMA JOBFAIR</th>
                                <th scope="col">URL JOBFAIR</th>
                                <th scope="col">KETERANGAN</th>
                                <th scope="col">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jobs as $jobfair)
                                <tr>
                                    <th scope="row">{{ $jobfair->id }}</th>
                                    <td>{{ $jobfair->nama_jobfair }}</td>
                                    <td>{{ $jobfair->url_jobfair }}</td>
                                    <td>{{ $jobfair->ket_jobfair }}</td>
                                    <td>
                                        <a class="btn" href="{{ route('events.edit', $event->id) }}">Edit</a>
                                        <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-toggle text-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">NAMA BEASISWA</th>
                                <th scope="col">URL BEASISWA</th>
                                <th scope="col">KETERANGAN</th>
                                <th scope="col">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($beasiswas as $beasiswa)
                                <tr>
                                    <th scope="row">{{ $beasiswa->id }}</th>
                                    <td>{{ $beasiswa->nama_beasiswa }}</td>
                                    <td>{{ $beasiswa->url_beasiswa }}</td>
                                    <td>{{ $beasiswa->ket_beasiswa }}</td>
                                    <td>
                                        <a class="btn" href="{{ route('events.edit', $event->id) }}">Edit</a>
                                        <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-toggle text-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table> --}}
                </div>
            </div>
    </div>
    {{-- end table --}}
    </main>
    </div>
@endsection
