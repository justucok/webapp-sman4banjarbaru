@extends('layouts.home')

@section('content')
    {{-- CTO section --}}
    @include('landing.sections.cto-section')

    {{-- job section --}}
    @include('landing.sections.job-section')

    {{-- scholarship section --}}
    @include('landing.sections.scholarship-section')

@endsection
