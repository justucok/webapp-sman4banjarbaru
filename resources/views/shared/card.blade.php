    <div class="container my-3">
        <div class="row justify-content-center">
            <h3>Event Terdekat</h3>
            @php
                $nearestEvent = $events
                    ->where('event_date', '>=', now()->format('Y-m-d'))
                    ->sortBy('event_date')
                    ->first();
            @endphp

            @if ($nearestEvent)
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title py-1">{{ $nearestEvent->event_name }}</h5>
                        <div class="row text-start">
                            <p class="card-subtitle mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/128/1827/1827319.png" alt="Logo"
                                    height="20px" class="d-inline-block align-text-top pe-1">
                                {{ $nearestEvent->event_date }}
                            </p>
                            <p class="card-subtitle mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/128/1827/1827336.png" alt="Logo"
                                    height="20px" class="d-inline-block align-text-top pe-1">
                                {{ $nearestEvent->event_time }}
                            </p>
                        </div>
                        <hr>
                        <p class="card-text">{{ $nearestEvent->note }}</p>
                    </div>
                </div>
            @else
                <p>Tidak ada acara terdekat.</p>
            @endif

        </div>
    </div>
