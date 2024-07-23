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
                            Data Jobfair
                        </div>
                        <div class="col">
                            <div class="mb-3 ">
                                <label for="jobfair_name" class="form-label">Nama Jobfair</label>
                                <input type="text" class="form-control" id="jobfair_name" name="jobfair_name"
                                    placeholder="Masukan Nama Jobfair Yang Akan Ditambahkan">
                                @error('jobfair_name')
                                    <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                @enderror
                                <label for="jobfair_url" class="form-label">URL</label>
                                <input type="text" class="form-control" id="jobfair_url" name="jobfair_url"
                                    placeholder="Masukan URL">
                                @error('jobfair_url')
                                    <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                @enderror
                                <label for="jobfair_ket" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="jobfair_ket" name="jobfair_ket" rows="3"
                                    placeholder="Masukan Keterangan Jobfair"></textarea>
                                @error('jobfair_ket')
                                    <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Data Event --}}
                {{-- Lampiran Event Start --}}
                <div class="container mt-3">
                    <div class="row align-items-start">
                        <div class=" text-primary fw-bold col">
                            Lampiran File
                        </div>
                        <div class="col">
                            <div class="row">
                                <div class="col-5">
                                    <label for="jobfair_image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="jobfair_image" name="jobfair_image">
                                    @error('jobfair_image')
                                        <span class="d-block text-danger mt-1"> {{ $message }} </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Lampiran Event End --}}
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
