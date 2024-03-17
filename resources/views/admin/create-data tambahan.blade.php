@extends('layout.admin-dashboard')

@section('content')
     {{-- Data Tambahan --}}
     <div class="container mt-2">
        <div class="row align-items-start">
            <div class="text-primary fw-bold col">
                Data Tambahan
            </div>
            <div class=" col ">
                <label for="achievement" class="form-label">Prestasi</label>
                <input type="text" class="form-control" id="achievement" name="achievement"
                    placeholder="Masukan Prestasi Anda">
                @error('achievement')
                    <span class="d-block text-danger mt-1"> {{ $message }} </span>
                @enderror
                <p>"Jika tidak memiliki prestasi, silahkan isi TIDAK."</p>
                <label for="instagram_account" class="form-label">Instagram</label>
                <input type="text" class="form-control" id="instagram_account"
                    name="instagram_account" placeholder="Masukan Instagram Anda">
                @error('instagram_account')
                    <span class="d-block text-danger mt-1"> {{ $message }} </span>
                @enderror
                <label for="facebook_account" class="form-label">Facebook</label>
                <input type="text" class="form-control" id="facebook_account" name="facebook_account"
                    placeholder="Masukan Facebook Anda">
                @error('facebook_account')
                    <span class="d-block text-danger mt-1"> {{ $message }} </span>
                @enderror
                <label for="other_account" class="form-label">Sosial Media Lainnya</label>
                <textarea class="form-control" id="other_account" name="other_account" rows="3"
                    placeholder="Masukan Sosial Media Anda"></textarea>
                @error('other_account')
                    <span class="d-block text-danger mt-1"> {{ $message }} </span>
                @enderror
            </div>
        </div>
    </div>
    {{-- End Data Tambahan --}}
@endsection