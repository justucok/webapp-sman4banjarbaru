@extends('layout.dashboard')

@section('content')
<!-- Image Start -->
<div class="container-fluid">
    <div class="row align-items-start">
        <div style="position: relative; width: 10000vh;">
            <img src="https://sman4banjarbaru.sch.id/themes/template3/images/head.jpg" class="d-block w-100" alt="..."
                style="height: 300px;">
            <div
                style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;">
                <h2>DATA DIRI ALUMNI</h2>
            </div>
        </div>
        <!-- Image End -->
        <!-- Form End -->
        
        <div class="border container text-start mt-6 px-6" style="padding: 0px 100px;">
            <!-- Menambahkan padding di kiri dan kanan -->
            <div class="border row align-items-center mt-4">
                <div class="col text-primary fw-bold">
                    Data Diri
                </div>
                <div class="containers-start row align-items-center">
                    <div class="col text-primary">
                    </div>
                    <div class=" col-11">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Nama</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1">
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">Alamat</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                            </div>
                            <label for="tanggal" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                style="width: 140px; height: 60px;">
                            <label for="pilihan" class="form-label">Angkatan</label>
                            <select class="form-select" id="pilihan" name="pilihan" style="width: 140px; height: 60px;">
                                <option value="1">Alumni</option>
                                <option value="2">2023</option>
                                <option value="3">2022</option>
                                <option value="4">2021</option>
                                <option value="5">2020</option>
                                <option value="6">2019</option>
                            </select>
                            <label for="pilihan" class="form-label">Jurusan</label>
                            <select class="form-select" id="pilihan" name="pilihan" style="width: 140px; height: 60px;">
                                <option value="1">Jurusan</option>
                                <option value="2">IPA</option>
                                <option value="3">IPS</option>
                            </select>
                            <label for="pilihan" class="form-label">Alumni Kelas</label>
                            <select class="form-select" id="pilihan" name="pilihan" style="width: 140px; height: 60px;">
                                <option value="1">Alumni Kelas</option>\
                                <option value="2">IPA 1</option>
                                <option value="3">IPA 2</option>
                                <option value="4">IPA 3</option>
                                <option value="5">IPS 1</option>
                                <option value="6">IPS 2</option>
                                <option value="7">IPS 3</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="row align-items-center">
                            <div class="col text-primary fw-bold">
                                Universitas
                            </div>
                            <div class="container-fluid text-start">
                                <div class="row align-items-center">
                                    <div class="col text-primary">
                                    </div>
                                    <div class="col-11">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">Universitas</label>
                                            <input type="email" class="form-control" id="exampleFormControlInput1">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row align-items-center">
                                        <div class="col text-primary fw-bold">
                                            Pekerjaan
                                        </div>
                                        <div class="container-fluid text-start">
                                            <div class="row align-items-center">
                                                <div class="col text-primary">
                                                </div>
                                                <div class="col-11">
                                                    <div class="mb-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label">Pekerjaan</label>
                                                        <input type="email" class="form-control"
                                                            id="exampleFormControlInput1">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="row align-items-center">
                                                    <div class="col text-primary fw-bold">
                                                        Data Diri
                                                    </div>
                                                    <div class="container-fluid text-start">
                                                        <div class="row align-items-center">
                                                            <div class="col text-primary">
                                                            </div>
                                                            <div class="col-11">
                                                                <div class="mb-3">
                                                                    <label for="exampleFormControlInput1"
                                                                        class="form-label">Prestasi</label>
                                                                    <input type="email" class="form-control"
                                                                        id="exampleFormControlInput1">
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-primary fw-bold">
                                                                    </div>
                                                                    <div class="container-fluid text-start">
                                                                        <div class="row align-items-center">
                                                                            <div class="col text-primary">
                                                                            </div>
                                                                            <div class="col-11">
                                                                                <div class="mb-3">
                                                                                    <label
                                                                                        for="exampleFormControlInput1"
                                                                                        class="form-label">Prestasi</label>
                                                                                    <input type="email"
                                                                                        class="form-control"
                                                                                        id="exampleFormControlInput1">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-12">
                                                                                <div class="row align-items-center">
                                                                                    <div
                                                                                        class="col text-primary fw-bold">
                                                                                    </div>
                                                                                    <div
                                                                                        class="container-fluid text-start">
                                                                                        <div
                                                                                            class="row align-items-center">
                                                                                            <div
                                                                                                class="col text-primary">
                                                                                            </div>
                                                                                            <div class="col-11">
                                                                                                <div class="mb-3">
                                                                                                    <label
                                                                                                        for="exampleFormControlTextarea1"
                                                                                                        class="form-label">Sosial
                                                                                                        Media
                                                                                                        Lainnya</label>
                                                                                                    <textarea
                                                                                                        class="form-control"
                                                                                                        id="exampleFormControlTextarea1"
                                                                                                        rows="3"></textarea>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- End Form -->
                                                                                <!-- Start Button -->
                                                                                <div
                                                                                    class="d-grid gap-2 d-md-flex justify-content-md-end mt-1">
                                                                                    <a class="register-link"
                                                                                        href="event.html">Batal</a>
                                                                                    <button
                                                                                        class="btn btn-primary me-md-2"
                                                                                        type="button">Simpan</button>
                                                                                </div>
                                                                                <!-- End Button -->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endsection