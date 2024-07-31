@extends('layout.dashboard')

@section('content')

<style>
    .card-img-top {
        width: 100%;
        height: 200px; /* Set the height you want for all images */
        object-fit: cover; /* This will crop the image to fit the dimensions */
    }
</style>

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
    {{-- Search bar Start --}}
    <div class="container">
        <form class="d-flex" action="{{ route('dashboard') }}" method="GET" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" name="search" aria-label="Search">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </form>
    </div>
    {{-- Search Bar End --}}
    {{-- Title Banner Informasi Beasiswa --}}
    <div class="container my-3 rounded bg-primary text-light text-center">
        <div class="row">
            <div class="col-12 fw-bold my-4">
                Informasi Beasiswa
            </div>
        </div>
    </div>
    {{-- End Title Banner Informasi Beasiswa --}}
    {{-- Card Section Informasi Beasiswa Start --}}
    <div class="container mx-auto align-item-center justify-center">
        <div class="row py-2 justify-content-center">
            @foreach ($scholarships as $scholarship)
                <div class="col-4 mb-4">
                    <div class="card mx-auto align-item-center justify-center text-center" style="width: 18rem;">
                        <div class="card-body">
                            @if ($scholarship->image)
                                <img src="{{ asset('storage/' . $scholarship->image) }}" class="card-img-top"
                                    alt="{{ $scholarship->nama_beasiswa }}">
                            @else
                                <img src="{{ asset('https://img.freepik.com/free-photo/business-finance-employment-female-successful-entrepreneurs-concept-laughing-pleasant-professional-businesswoman-real-estate-broker-showing-clients-good-deal-carry-laptop-hand_1258-97907.jpg?ga=GA1.1.150392406.1722450813&semt=ais_hybrid') }}"
                                    class="card-img-top" alt="Default Image">
                            @endif
                            <h5 class="card-title">{{ $scholarship->nama_beasiswa }}</h5>
                            <p class="card-text">{{ $scholarship->ket_beasiswa }}</p>
                            <a href="{{ $scholarship->url_beasiswa }}" class="btn btn-primary">Go to Beasiswa</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    {{-- Card Section Informasi Beasiswa End --}}
    {{-- Title Banner Informasi Job Fair Start --}}
    <div class="container my-3 rounded bg-primary text-light text-center">
        <div class="row">
            <div class="col-12 fw-bold my-4">
                Informasi Job Fair
            </div>
        </div>
    </div>
    {{-- Title Banner Informasi Job Fair End --}}
    {{-- Card Section Informasi Job Fair Start --}}
    <div class="container mx-auto align-item-center justify-center">
        <div class="row py-2 justify-content-center">
            @foreach ($jobfairs as $jobfair)
                <div class="col-4 mb-4">
                    <div class="card mx-auto align-item-center justify-center text-center" style="width: 18rem;">
                        <div class="card-body">
                            @if ($jobfair->image)
                                <img src="{{ asset('storage/' . $jobfair->image) }}" class="card-img-top"
                                    alt="{{ $jobfair->nama_jobfair }}">
                            @else
                                <img src="{{ asset('https://img.freepik.com/free-photo/business-finance-employment-female-successful-entrepreneurs-concept-laughing-pleasant-professional-businesswoman-real-estate-broker-showing-clients-good-deal-carry-laptop-hand_1258-97907.jpg?ga=GA1.1.150392406.1722450813&semt=ais_hybrid') }}"
                                    class="card-img-top" alt="Default Image">
                            @endif
                            <h5 class="card-title">{{ $jobfair->nama_jobfair }}</h5>
                            <p class="card-text">{{ $jobfair->ket_jobfair }}</p>
                            <a href="{{ $jobfair->url_jobfair }}" class="btn btn-primary">Go to Jobfair</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    {{-- Card Section Informasi Job Fair End --}}
    {{-- Title Banner Informasi Job Fair Start --}}
    <div class="container my-3 rounded bg-primary text-light text-center">
        <div class="row">
            <div class="col-12 fw-bold my-4">
                Event Umum
            </div>
        </div>
    </div>
    {{-- Title Banner Informasi Job Fair End --}}
    {{-- Event List Start --}}
    @include('shared.event-list')
    {{-- Event List End --}}
@endsection
