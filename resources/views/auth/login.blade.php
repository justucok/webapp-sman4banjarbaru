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
    {{-- LAYOUT START --}}
    <div class="container-fluid align-item-center">
        <div class="row align-items-center " style="height: 100vh;">
            <div class="col-md-6 bg-light d-flex justify-content-center align-items-center" style="height: 100vh; background-color: #DCDAD6;">
                {{-- LOGO --}}
                <img src="https://static.schoolmedia.id/assets/socmed/NI/photo/sman4banjarbaru.png"
                        class="rounded mx-auto d-block" style="max-height: 180px; width: auto;" alt="...">
            </div>
            <div class="col-md-6 p-4 border">
                <form>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword1">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>

    {{-- LAYOUT END --}}
</body>

</html>
