@extends('layout.dashboard')

@section('content')
    {{-- Img Banner Start --}}
    <div style="position: relative; text-align: center;">
        <img src="https://sman4banjarbaru.sch.id/themes/template3/images/head.jpg" class="img-fluid"
            style="height: 300px; width: 100%" alt="...">
        <div
            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 30px; font-weight: bold;">
            DATA DIRI ALUMNI
        </div>
    </div>
    {{-- Img Banner End --}}
    {{-- Form --}}

    <div class="container border border-2 rounded my-2 ">
        {{-- Data diri --}}
        <div class="container mt-3 ">
            <div class="row align-items-start">
                <div class=" text-primary fw-bold col">
                    Data Diri
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Nama</label>
                        <input type="email" class="form-control" id="exampleFormControlInput1"
                            placeholder="Masukan Nama Lengkap Anda">
                        <label for="exampleFormControlTextarea1" class="form-label">Alamat</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                            placeholder="Masukan Alamat Lengkap Anda"></textarea>
                    </div>
                    <label for="pilihan" class="form-label">Angkatan</label>
                    <select class="form-select" id="pilihan" name="pilihan" style="width: 120px; height: 40px;">
                        <option value="1">Alumni</option>
                        <option value="2">2023</option>
                        <option value="3">2022</option>
                        <option value="4">2021</option>
                        <option value="5">2020</option>
                        <option value="6">2019</option>
                    </select>
                    <label for="pilihan" class="form-label">Jurusan</label>
                    <select class="form-select" id="pilihan" name="pilihan" style="width: 120px; height: 40px;">
                        <option value="1">Jurusan</option>
                        <option value="2">IPA</option>
                        <option value="3">IPS</option>
                    </select>
                </div>
            </div>
        </div>
        {{-- End Data diri --}}
        {{-- Universitas --}}
        <div class="container mt-2 ">
            <div class="row align-items-center">
                <div class="text-primary fw-bold col">
                    Universitas
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Universitas</label>
                        <input type="email" class="form-control" id="exampleFormControlInput1"
                            placeholder="Masukan Universitas Anda">
                    </div>
                </div>
            </div>
        </div>
        {{-- End Universitas --}}
        {{-- Pekerjaan --}}
        <div class="container  mt-2">
            <div class="row align-items-start">
                <div class="text-primary fw-bold col">
                    Pekerjaan
                </div>
                <div class="col">
                    <label for="exampleFormControlInput1" class="form-label">Pekerjaan</label>
                    <input type="email" class="form-control" id="exampleFormControlInput1"
                        placeholder="Masukan Pekerjaan Anda">
                </div>
            </div>
        </div>
        {{-- End Pekerjaan --}}
        {{-- Data Tambahan --}}
        <div class="container mt-2">
            <div class="row align-items-start">
                <div class="text-primary fw-bold col">
                    Data Tambahan
                </div>
                <div class=" col ">
                    <label for="exampleFormControlInput1" class="form-label">Prestasi</label>
                    <input type="email" class="form-control" id="exampleFormControlInput1"
                        placeholder="Masukan Prestasi Anda">
                    <label for="exampleFormControlInput1" class="form-label">Instagram</label>
                    <input type="email" class="form-control" id="exampleFormControlInput1"
                        placeholder="Masukan Instagram Anda">
                    <label for="exampleFormControlInput1" class="form-label">Facebook</label>
                    <input type="email" class="form-control" id="exampleFormControlInput1"
                        placeholder="Masukan Facebook Anda">
                    <label for="exampleFormControlTextarea1" class="form-label">Sosial Media Lainnya</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                        placeholder="Sosial Media Anda"></textarea>
                </div>
            </div>
        </div>
        {{-- End Data Tambahan --}}
        <!-- Start Button -->
        <div class="d-grid gap-3 d-md-flex justify-content-md-end my-1">
            <a class="nav-link" href="event.html">Batal</a>
            <button class="btn btn-primary me-md-2" type="button">Simpan</button>
        </div>
        <!-- End Button -->
    </div>

    {{-- Form End --}}
@endsection
