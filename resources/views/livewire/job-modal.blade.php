<div class="p-6">

    <h2 class="text-2xl font-bold">
        {{ $job->title }}
    </h2>

    <p class="text-sm text-gray-500 mt-1">
        {{ $job->company->name }}
    </p>

    <div class="mt-4 prose max-w-none">
        {!! $job->description !!}
    </div>

    <div class="mt-6">
        <a href="{{ $job->company->website }}"
           target="_blank"
           class="inline-block bg-indigo-600 text-white px-4 py-2 rounded">
            Company Website
        </a>
    </div>

</div>
