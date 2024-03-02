@extends('layout.auth')

@section('content')
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-8 col-md-8 infinity-form-container">
                    <div class="col-lg-9 col-md-12 col-sm-9 col-xs-12 infinity-form">
                        <div class=" mb-4">
                            <label class="fs-4 fw-bold ">Daftar</label>
                        </div>
                        <!-- Input Box -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input class="form-control" name="email" id="email" type="email"
                                placeholder="Masukan email anda" aria-label="enabled input example" enabled>
                            @error('email')
                                <span class="d-block fs-6 text-danger mt-2">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input class="form-control" name="name" id="name" type="text"
                                placeholder="Masukan nama anda" aria-label="enabled input example" enabled>
                            @error('name')
                                <span class="d-block fs-6 text-danger mt-2">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input class="form-control" name="password" id="password" type="password"
                                placeholder="Masukan password anda" aria-label="enabled input example" enabled>
                            @error('password')
                                <span class="d-block fs-6 text-danger mt-2">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input class="form-control" type="password" name="password_confirmation"
                                id="password_confirmation" placeholder="Konfirmasi password anda"
                                aria-label="enabled input example" enabled>
                            @error('password_confirmation')
                                <span class="d-block fs-6 text-danger mt-2">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Login Button -->
                        <div class="d-grid gap-2 py-2">
                            <button class="btn btn-primary" type="submit"
                                style="background-color: #1375AC;">Daftar</button>
                        </div>
                        <div class="text-center mb-5 text-black">Sudah punya akun ?
                            <a class="register-link" type="submit" href="{{ route('login') }}">Masuk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
@endsection
