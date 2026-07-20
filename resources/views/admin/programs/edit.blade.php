@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Edit Program</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('viewPrograms')}}">Program Gerakan</a></li>
                    <li class="breadcrumb-item">Edit</li>
                </ul>
            </div>
        </div>
        <!-- [ page-header ] end -->
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-top-0">
                        <div class="card-body personal-info">
                            <div class="mb-4">
                                <h5 class="fw-bold mb-0">Edit Program Gerakan</h5>
                            </div>
                            
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <form action="{{ route('updateProgram', $program->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="nama" class="fw-semibold">Nama Program: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Green Leadership Indonesia" value="{{ old('nama', $program->nama) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="nama_en" class="fw-semibold text-success">Nama Program (EN) <span class="text-danger">*</span>: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="nama_en" id="nama_en" class="form-control" placeholder="Example: Green Leadership Indonesia" value="{{ old('nama_en', $program->nama_en) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="deskripsi" class="fw-semibold">Deskripsi Singkat: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" placeholder="Tuliskan ringkasan singkat profil program..." required>{{ old('deskripsi', $program->deskripsi) }}</textarea>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="deskripsi_en" class="fw-semibold text-success">Deskripsi Singkat (EN) <span class="text-danger">*</span>: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <textarea name="deskripsi_en" id="deskripsi_en" rows="4" class="form-control" placeholder="Write a short summary profile of the program in English..." required>{{ old('deskripsi_en', $program->deskripsi_en) }}</textarea>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="link" class="fw-semibold">Tautan / Link: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="link" id="link" class="form-control" placeholder="Masukkan URL relatif (contoh: /green-leadership) atau URL lengkap" value="{{ old('link', $program->link) }}" required>
                                        <small class="text-muted d-block mt-1">Gunakan rute relatif yang ada seperti <code>/green-leadership</code>, <code>/civic-education</code>, <code>/you-rings</code>, atau rute lainnya.</small>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="logo" class="fw-semibold">Logo Program: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="mb-3">
                                            <p class="text-muted mb-1">Logo Saat Ini:</p>
                                            <img src="{{ asset('storage/' . $program->logo) }}" alt="Logo Current" style="max-height: 60px; max-width: 60px; object-fit: contain; border-radius: 50%; background: #eee; padding: 5px; border: 1px solid #ddd;">
                                        </div>
                                        <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                                        <small class="text-muted mt-1 d-block">Pilihlah file baru jika Anda ingin mengganti logo program (maks 2MB).</small>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="gambar" class="fw-semibold">Gambar Latar Belakang: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="mb-3">
                                            <p class="text-muted mb-1">Gambar Latar Saat Ini:</p>
                                            <img src="{{ asset('storage/' . $program->gambar) }}" alt="Bg Current" style="max-height: 100px; width: 180px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; padding: 3px;">
                                        </div>
                                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                                        <small class="text-muted mt-1 d-block">Pilihlah file baru jika Anda ingin mengganti gambar latar belakang kartu (maks 3MB).</small>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-10 offset-lg-2">
                                        <button class="btn btn-primary" type="submit">Perbarui Program</button>
                                        <a href="{{ route('viewPrograms') }}" class="btn btn-light ms-2">Batal</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
