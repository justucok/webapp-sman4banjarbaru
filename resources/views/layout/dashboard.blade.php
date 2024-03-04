<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEM INFORMASI ALUMNI</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<header>
    {{-- Navbar Start --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand fw-bold d-none d-sm-block" href="#">
                <img src="https://static.schoolmedia.id/assets/socmed/NI/photo/sman4banjarbaru.png" alt="" width="auto"
                    height="30" class="d-inline-block align-text-top me-2">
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
                        <button class="btn btn-sm btn-outline-secondary ms-2" type="button">Log Out</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    {{-- Navbar End --}}
</header>

<body>
    {{-- Img Banner Start --}}
    <div style="position: relative; text-align: center;">
        <img src="https://sman4banjarbaru.sch.id/themes/template3/images/head.jpg" class="img-fluid"
            style="height: 300px; width: 100%" alt="...">
        <div
            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 30px; font-weight: bold;">
            EVENT YANG AKAN DIBUKA
        </div>
    </div>
    {{-- Img Banner End --}}
    {{-- Card Start --}}
    <div class="container-fluid my-3">
        <div class="row">
            <div class="col-12">
                <h3>Event Terdekat</h3>
                <div class="card" style="width: 18rem;">
                    <div class="card-body"">
                        <h5 class=" card-title">Card title</h5>
                        <div class="row">
                            <div class="col-2">
                                <img src="https://cdn-icons-png.flaticon.com/128/1827/1827319.png"
                                    class="rounded mx-auto d-block " style="height: 20px;" alt="...">
                            </div>
                            <div class="col-10">
                                jam
                            </div>
                            <div class="col-2">
                                <img src="https://cdn-icons-png.flaticon.com/128/1827/1827336.png"
                                    class="rounded mx-auto d-block" style="height: 20px" alt="...">
                            </div>
                            <div class="col-10">
                                jam
                            </div>
                        </div>
                        <hr>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of
                            the card's content.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Card End --}}
    {{-- Title Banner --}}
    <div class="container my-3 rounded bg-primary text-light text-center">
        <div class="row">
            <div class="col-12 fw-bold my-4">
                Event Yang Akan Dibuka
            </div>
        </div>
    </div>
    {{-- End Title Banne --}}
    {{-- Search bar Start --}}
    <div class="container">
        <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
    </div>
    {{-- Search Bar End --}}
    {{-- Event List Start --}}
    <div class="container  my-3">
        <div class="row my-3">
            <div class="card">
                <div class="card-body">
                    <h5 class=" card-title">Card title</h5>
                    <div class="row text-start">
                        <p class="card-subtitle mb-2">
                            <img src="https://cdn-icons-png.flaticon.com/128/1827/1827319.png" alt="Logo" height="20px"
                                class="d-inline-block align-text-top pe-1">
                            Tanggal: --
                        </p>
                        <p class="card-subtitle mb-2">
                            <img src="https://cdn-icons-png.flaticon.com/128/1827/1827336.png" alt="Logo" height="20px"
                                class="d-inline-block align-text-top pe-1">
                            Pukul: --
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Event List End --}}

</body>
{{-- Footer Start --}}
<footer>
    <div class="bg-black text-end p-2 text-light">
        <p>SMA Negeri 4 Banjarbaru <br> &copy; Copyright 2024</p>
    </div>
</footer>
{{-- Footer End --}}
</html>