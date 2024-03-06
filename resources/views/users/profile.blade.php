@extends('layout.dashboard')

@section('content')
    {{-- Img Banner Start --}}
    <div style="position: relative; text-align: center;">
        <img src="https://sman4banjarbaru.sch.id/themes/template3/images/head.jpg" class="img-fluid"
            style="height: 300px; width: 100%" alt="...">
        <div
            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 30px; font-weight: bold;">
            DATA DIRI ALUMNI
        </div>
    </div>
    {{-- Img Banner End --}}
    {{-- Form --}}

    @include('shared.form-alumni')

    {{-- Form End --}}
@endsection
