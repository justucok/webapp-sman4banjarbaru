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
                    <a href="{{ route('scholarships.index') }}" class="block transition-colors hover:text-gray-900"> Scholarships </a>
                    {{-- <p class="block transition-colors hover:text-gray-900"> Beasiswa </p> --}}
            </ol>
        </nav>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-3">

            @forelse($scholarships as $scholarship)
                <div class="rounded-lg border border-gray-200 p-6">

                    <div class="inline-flex rounded-lg bg-gray-100 p-3 text-gray-700">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 14l6.16-3.422A12.083 12.083 0 0 1 21 17.5c0 1.657-3.582 3-8 3s-8-1.343-8-3a12.083 12.083 0 0 1 2.84-6.922L12 14Z" />
                        </svg>

                    </div>

                    <h3 class="mt-4 text-lg font-semibold text-gray-900">
                        <a href="{{ route('scholarships.show', $scholarship->id) }}">{{ $scholarship->title }}</a>
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $scholarship->university->name }}
                    </p>

                    <p class="mt-2 text-pretty text-gray-700">
                        {{ Str::limit($scholarship->description, 100) }}
                    </p>

                    <p class="mt-2 text-sm text-gray-500">
                        Deadline: {{ $scholarship->deadline?->format('d M Y') }}
                    </p>

                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-8">
                    Tidak ada beasiswa tersedia
                </div>
            @endforelse

        </div>
    </div>
@endsection
