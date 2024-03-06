@extends('layout.dashboard')

@section('content')
    {{-- Img Banner Start --}}
    <div style="position: relative; text-align: center;">
        <img src="https://sman4banjarbaru.sch.id/themes/template3/images/head.jpg" class="img-fluid"
            style="height: 300px; width: 100%" alt="...">
        <div
            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 30px; font-weight: bold;">
            EVENT YANG AKAN DIBUKA
        </div>
    </div>
    {{-- Img Banner End --}}
    {{-- Flash Message --}}
    @include('shared.flash-message')
    {{-- End Flash Message --}}
    {{-- Card Start --}}
    @include('shared.card')
    {{-- Card End --}}
    {{-- Title Banner --}}
    <div class="container my-3 rounded bg-primary text-light text-center">
        <div class="row">
            <div class="col-12 fw-bold my-4">
                Event Yang Akan Dibuka
            </div>
        </div>
    </div>
    {{-- End Title Banne --}}
    {{-- Search bar Start --}}
    <div class="container">
        <form class="d-flex" action="{{ route('dashboard') }}" method="GET" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" name="search" aria-label="Search">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </form>
    </div>
    {{-- Search Bar End --}}
    {{-- Event List Start --}}
    @include('shared.event-list')
    {{-- Event List End --}}
@endsection
