<section>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <header>
            <h2 class="text-xl font-bold text-gray-900 sm:text-3xl">Lowongan Kerja Terbaru </h2>

            {{-- <p class="mt-4 max-w-md text-gray-500">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Itaque praesentium cumque iure
                dicta incidunt est ipsam, officia dolor fugit natus?
            </p> --}}
        </header>

        <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @forelse($jobs as $job)
                <li>
                    {{-- <a href="#"
                        wire:click.prevent="$dispatch('openModal', { component: 'job-modal', arguments: { jobId: {{ $job->id }} } })"
                        class="group block overflow-hidden cursor-pointer"
                    >
                        <img src="{{ $job->company->logo_url ?? 'https://via.placeholder.com/400' }}"
                            class="h-56 w-full object-cover">

                        <div class="bg-white pt-3">
                            <h3 class="text-sm text-gray-700">
                                {{ $job->title }}
                            </h3>

                            <p class="text-xs text-gray-500">
                                {{ $job->company->name }}
                            </p>
                        </div>
                    </a> --}}

                    <a href="{{ route('jobs.show', $job->id) }}" class="group block overflow-hidden">

                        {{-- <img src="{{ $job->company->logo ?? 'https://placehold.co/400x400?text=Company+logo&font=roboto' }}" --}}
                        <img src="https://placehold.co/400x400?text=Company+logo&font=roboto"
                            class="h-60 w-full object-cover transition duration-500 group-hover:scale-105">

                        <div class="relative bg-white pt-3">

                            <h3 class="text-sm text-gray-700 font-semibold group-hover:underline">
                                {{ $job->title }}
                            </h3>

                            <p class="text-xs text-gray-500">
                                {{ $job->company->name }}
                            </p>

                            <p class="mt-2 text-sm font-medium text-gray-900">
                                {{ $job->location }}
                            </p>

                        </div>
                    </a>
                </li>

            @empty
                <li class="col-span-full text-center text-gray-500 py-8">
                    Tidak ada lowongan tersedia
                </li>
            @endforelse
        </ul>

    </div>

</section>
