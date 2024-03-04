<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Informasi Alumni SMAN 4 Banjarbaru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <!-- {{-- LAYOUT START --}} -->
    <div class="container-fluid align-item-cente bg-secondary" style="height: 100vh">
        <div class="row align-items-center">
            @include('shared.logo')
            <div class="col-md-6 p-4 ">
                @yield('content')
            </div>
        </div>
    </div>
    <!-- {{-- LAYOUT END --}} -->
</body>

</html>
