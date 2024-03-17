@extends('layout.admin-dashboard')

@section('content')
    {{-- Universitas --}}
    <div class="container mt-3 ">
        <div class="row align-items-start">
            <div class=" text-primary fw-bold col">
                Universitas
            </div>
            <div class="col">
                <div class="mb-3 ">
                    <label for="university" class="form-label">Universitas</label>
                    <input type="text" class="form-control" id="university" name="university"
                        placeholder="Masukan Universitas Anda">
                    @error('university')
                        <span class="d-block text-danger mt-1"> {{ $message }} </span>
                    @enderror
                    <label for="major" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" id="major" name="major"
                        placeholder="Masukan Jurusan Anda">
                    @error('major')
                        <span class="d-block text-danger mt-1"> {{ $message }} </span>
                    @enderror
                    <p>"Jika tidak berkuliah, silahkan isi TIDAK."</p>
                </div>
            </div>
        </div>
    </div>
    {{-- End Universitas --}}
@endsection