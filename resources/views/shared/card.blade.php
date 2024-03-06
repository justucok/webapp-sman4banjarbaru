    <div class="container my-3">
        <div class="row justify-content-center">
            <h3>Event Terdekat</h3>
            @foreach ($events->where('event_date', '>=', now()->format('Y-m-d'))->sortBy('event_date') as $event)
                <div class="card " style="margin: 0px 10px">
                    <div class="card-body">
                        <h5 class="card-title py-1">{{ $event->event_name }}</h5>
                        <div class="row text-start">
                            <p class="card-subtitle mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/128/1827/1827319.png" alt="Logo"
                                    height="20px" class="d-inline-block align-text-top pe-1">
                                {{ $event->event_date }}
                            </p>
                            <p class="card-subtitle mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/128/1827/1827336.png" alt="Logo"
                                    height="20px" class="d-inline-block align-text-top pe-1">
                                {{ $event->event_time }}
                            </p>
                        </div>
                        <hr>
                        <p class="card-text">{{ $event->note }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
