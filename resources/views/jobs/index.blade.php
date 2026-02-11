@extends('layouts.home')

@section('content')
    {{-- breadcrumb --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center gap-1 text-sm text-gray-700">
                <li>
                    <a href="{{ route('home.index') }}" class="block transition-colors hover:text-gray-900"> Home </a>
                </li>

                <li class="rtl:rotate-180">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                </li>

                <li>
                    <a href="{{ route('jobs.index') }}" class="block transition-colors hover:text-gray-900"> Jobs </a>
                    {{-- <p class="block transition-colors hover:text-gray-900"> Jobs </p> --}}
                </li>
            </ol>
        </nav>
    </div>


    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-3">

            @forelse($jobs as $job)
                <div class="rounded-lg border border-gray-200 p-6">

                    <div class="inline-flex rounded-lg bg-gray-100 p-3 text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-lg font-semibold text-gray-900">
                        <a href="#">
                            {{ $job->title }}
                        </a>
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $job->company->name }}
                    </p>

                    <p class="mt-2 text-pretty text-gray-700">
                        {{ $job->title }}
                    </p>

                    <p class="mt-2 text-sm text-gray-500">
                        Posted: {{ $job->created_at->format('d M Y') }}
                    </p>

                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-8">
                    Tidak ada pekerjaan tersedia
                </div>
            @endforelse

        </div>
    </div>
@endsection
