@extends('layout.auth')

@section('content')
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-8 col-md-8 infinity-form-container">
                <div class="col-lg-9 col-md-12 col-sm-9 col-xs-12 infinity-form">
                    <div class=" mb-4">
                        <label class="fs-4 fw-bold ">Masuk</label>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input class="form-control" name="email" id="email" type="email" placeholder="Masukan email anda"
                            aria-label="enabled input example" enabled>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input class="form-control" name="password" id="password" type="password"
                            placeholder="Masukan password anda" aria-label="enabled input example"
                            enabled>
                    </div>

                    <!-- Login Button -->
                    <div class="d-grid gap-4 pt-5 pb-2">
                        <button class="btn btn-primary"
                            type="submit" style="background-color: #1375AC;">Masuk</button>
                    </div>
                    <div class="text-center mb-5 p-2 text-black">Belum punya akun?
                        <a class="register-link" href="{{ route('register') }}">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</form>
@endsection

