@extends('layout.admin-dashboard')

@section('content')
    <div class="container m-2 ">
            <div class="container border border-2 rounded my-2 ">
                <form action="" method="POST">
                    @csrf
                    {{-- Data event --}}
                    <div class="container mt-3 ">
                        <div class="row align-items-start">
                            <div class=" text-primary fw-bold col">
                                Data Beasiswa
                            </div>
                            <div class="col">
                                <div class="mb-3 ">
                                    <label for="beasiswa_name" class="form-label">Nama Beasiswa</label>
                                    <input type="text" class="form-control" id="beasiswa_name" name="beasiswa_name"
                                        placeholder="Masukan Nama Beasiswa" value="">
                                    @error('beasiswa_name')
                                        <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                    @enderror
                                    <label for="beasiswa_url" class="form-label">URL</label>
                                    <input type="text" class="form-control" id="beasiswa_url" name="beasiswa_url"
                                        placeholder="Masukan URL" value="">
                                    @error('beasiswa_url')
                                        <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                    @enderror
                                    <label for="beasiswa_ket" class="form-label">Keterangan</label>
                                    <textarea class="form-control" id="beasiswa_ket" name="beasiswa_ket" rows="3" placeholder="Masukan Keterangan Beasiswa" ></textarea>
                                    @error('beasiswa_ket')
                                        <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Data Event --}}
                    {{-- Tanggal Event --}}
                    <div class="container mt-3">
                        <div class="row align-items-start">
                            <div class=" text-primary fw-bold col">
                                Tanggal & Jam
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-5">
                                        <label for="beasiswa_image" class="form-label">Image</label>
                                        <input type="file" class="form-control" id="beasiswa_image" name="beasiswa_image" value="">
                                        @error('beasiswa_image')
                                            <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                                                   </div>
                            </div>
                        </div>
                        <!-- Start Button -->
                        <div class="d-grid gap-3 d-md-flex justify-content-md-end my-2">
                            <a class="nav-link my-2" href="{{ route('events.index') }}">Batal</a>
                            <button class="btn btn-primary me-md-2" type="submit">Simpan</button>
                        </div>
                        <p class="text-center text-danger">"Semua Kolom Wajib Diisi!!!."</p>
                        <!-- End Button -->
                </form>
            </div>
    </div>
@endsection
