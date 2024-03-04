<div class="container">
    <div class="row mt-3">
        <div class="col">
            <div class="card-group">
                @foreach ($events as $event)
                    <div class="card mx-3" style="width: 18rem;">
                        <img src="https://cdn-icons-png.flaticon.com/512/1968/1968779.png" class="card-img-top"
                            alt="img not found.." style="height: 30px; width: 30px; margin: 20px;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $event->event_name }}</h5>
                            <img src="https://cdn-icons-png.flaticon.com/512/10742/10742477.png" class="card-img-top"
                            alt="img not found.." style="height: 20px; width: 20px;">
                            <span class="ms-1">{{ $event->event_date }}</span><br>
                            <img src="https://cdn-icons-png.flaticon.com/512/1827/1827336.png" class="card-img-top"
                            alt="img not found.." style="height: 20px; width: 20px;">
                            <span class="ms-1">{{ $event->event_time }}</span>
                            <hr>
                            <p class="card-text text-center">{{ $event->note }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
