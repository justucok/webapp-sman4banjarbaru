@extends('layout.dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row align-items-start">
            <div class="col-12 p-0">
                <img src="https://sman4banjarbaru.sch.id/themes/template3/images/head.jpg" class="image-fluid w-100"
                    alt="..." style="height: 300px; ">
                <div
                    style="position: absolute; top: 35%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;">
                    <h2>EVENT TERBARU</h2>
                </div>
            </div>
            <!-- Image End -->
            <!-- Card  Start -->

            @include('shared.card')

            <!-- Card End-->
            {{-- Text Bar Start --}}

            <div class="container justify-content-center">
                <div class="d-flex badge justify-content-center align-items-center bg-primary text-wrap" style="height: 80px; margin: 10px 100px">
                    <h5 class="fw-bold text-center">Event Yang Akan Dibuka</h5>
                </div>
            </div>

            <!-- Text Bar End -->

            <div class="row align-items-start">
                <div class="col">
                    <div class="container mt-2">
                        <div class="container mt-2">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="container text-center">
                                        <div class="row">
                                            <div class="col">
                                                <!-- Start Search Bar -->
                                                @include('shared.search-bar')
                                                <!-- End Search Bar -->
                                                {{-- <div class="container text-center">
                                                    <div class="row">
                                                        <div class="col">

                                                            <!-- Button Start -->
                                                            {{-- @include('shared.search-filter-button') --}}
                                                            <!-- Button End -->
                                                        {{-- </div>
                                                    </div>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- button End -->
                                </div>
                                <!-- Card Start -->
                                @include('shared.event-list')
                                <!-- Card End -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
