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

                <li class="rtl:rotate-180">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                </li>

                <li>
                    <span class="block text-gray-900"> {{ $job->company->slug }} </span>
                </li>
            </ol>
        </nav>
    </div>

    {{-- job section --}}
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-8">
            {{-- company profile --}}
            <div class="h-32 rounded">
                <div class="flex items-start gap-4">
                    <img src="{{ $job->company->logo ?? 'https://placehold.co/400x400?text=Company+logo&font=roboto' }}"
                        class="size-20 rounded object-cover">

                    <div>
                        <h3 class="font-medium text-gray-900 sm:text-lg">{{ $job->company->name }}</h3>

                        <p class="mt-0.5 text-gray-700">
                            {{ $job->company->address }}
                        </p>
                    </div>
                </div>
            </div>
            {{-- job detail --}}
            <div class="h-auto rounded lg:col-span-2">
                <div class="flow-root">
                    <dl class="-my-3 divide-y divide-gray-200 text-sm *:even:bg-gray-50">
                        <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                            <dt class="font-medium text-gray-900">Job Title</dt>
                            <dd class="text-gray-700 sm:col-span-2">{{ $job->title }}</dd>
                        </div>

                        <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                            <dt class="font-medium text-gray-900">Location</dt>
                            <dd class="text-gray-700 sm:col-span-2">{{ $job->location }}</dd>
                        </div>

                        <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                            <dt class="font-medium text-gray-900">Salary</dt>
                            <dd class="text-gray-700 sm:col-span-2">
                                @if (!empty($job->salary))
                                    {{ $job->salary }}
                                @else
                                    Not specified
                                @endif
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                            <dt class="font-medium text-gray-900">Description</dt>
                            <dd class="text-gray-700 sm:col-span-2">
                                {{ $job->description }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
