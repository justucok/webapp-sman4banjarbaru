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
        <form action=" {{ route('profile-store') }} " method="POST">
            @csrf
            {{-- Data diri --}}
            <div class="container mt-3 ">
                <div class="row align-items-start">
                    <div class=" text-primary fw-bold col">
                        Data Diri
                    </div>
                    <div class="col">
                        <div class="mb-3 ">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Masukan Nama Lengkap Anda">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Masukan Alamat Lengkap Anda"></textarea>
                            <label for="birth" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="birth" name="birth">
                            <label for="graduate" class="form-label">Angkatan</label>
                            <input type="number" class="form-control" id="graduate" name="graduate" placeholder="2020">
                            <label for="class" class="form-label">Kelas</label>
                            <input type="text" class="form-control" id="class" name="class"
                                placeholder="12 MIPA 1">
                            <label for="phone" class="form-label">Nomor WhatApps</label>
                            <input type="phone" class="form-control" id="phone" name="phone"
                                placeholder="081234567890">
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Data diri --}}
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
                            <label for="major" class="form-label">Jurusan</label>
                            <input type="text" class="form-control" id="major" name="major"
                                placeholder="Masukan Jurusan Anda">
                            <p>"Jika tidak berkuliah, silahkan isi TIDAK."</p>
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
                        <label for="job" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" id="job" name="job"
                            placeholder="Masukan Pekerjaan Anda">
                        <label for="office_address" class="form-label">Alamat Kantor</label>
                        <textarea class="form-control" id="office_address" name="office_address" rows="3"
                            placeholder="Masukan Alamat Kantor Anda"></textarea>
                        <p>"Jika tidak bekerja, silahkan isi TIDAK."</p>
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
                        <label for="achievement" class="form-label">Prestasi</label>
                        <input type="text" class="form-control" id="achievement" name="achievement"
                            placeholder="Masukan Prestasi Anda">
                        <p>"Jika tidak memiliki prestasi, silahkan isi TIDAK."</p>
                        <label for="instagram_account" class="form-label">Instagram</label>
                        <input type="text" class="form-control" id="instagram_account" name="instagram_account"
                            placeholder="Masukan Instagram Anda">
                        <label for="facebook_account" class="form-label">Facebook</label>
                        <input type="text" class="form-control" id="facebook_account" name="facebook_account"
                            placeholder="Masukan Facebook Anda">
                        <label for="other_account" class="form-label">Sosial Media Lainnya</label>
                        <textarea class="form-control" id="other_account" name="other_account" rows="3"
                            placeholder="Masukan Sosial Media Anda"></textarea>
                    </div>
                </div>
            </div>
            {{-- End Data Tambahan --}}
            <!-- Start Button -->
            <div class="d-grid gap-3 d-md-flex justify-content-md-end my-1">
                <a class="nav-link" href="{{ route('dashboard') }}">Batal</a>
                <button class="btn btn-primary me-md-2" type="submit">Simpan</button>
            </div>
            <p class="text-center text-danger">"Semua Kolom Wajib Diisi!!!."</p>
            <!-- End Button -->
        </form>
    </div>

    {{-- Form End --}}
@endsection
