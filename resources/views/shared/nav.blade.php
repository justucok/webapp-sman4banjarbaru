<nav class="navbar navbar-expand-lg fw-bold navbar-light bg-light">
    <div class="container">
        <!-- Navbar brand -->
        <img src="https://static.schoolmedia.id/assets/socmed/NI/photo/sman4banjarbaru.png" alt=""
            style="width: 60px; height: auto;">
        <a class="navbar-brand p-2" href="#">SISTEM INFORMASI ALUMNI</a>

        <!-- Collapse button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('dashboard') }}">Event</a>
                </li>
                <li class="nav-item " >
                    <button class="btn btn-secondary position-relative">
                        <a class="text-decoration-none text-light fw-bold" href="{{ route('profile') }}">Profile</a>
                      </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
