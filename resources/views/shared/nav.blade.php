<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand fw-bold d-none d-sm-block" href="#">
            <img src="https://static.schoolmedia.id/assets/socmed/NI/photo/sman4banjarbaru.png" alt=""
                width="auto" height="30" class="d-inline-block align-text-top me-2">
            SISTEM INFORMASI ALUMNI
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active text-dark" href="{{ route('dashboard') }}"
                        style="text-decoration: none;">Event</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('profile') }}"
                        style="text-decoration: none;">Profil</a>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }} " method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary ms-2" type="submit">Log Out</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
