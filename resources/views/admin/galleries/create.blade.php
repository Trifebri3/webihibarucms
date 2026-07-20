@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Tambah Foto Galeri</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.galleries.index')}}">Galeri Foto</a></li>
                    <li class="breadcrumb-item">Tambah</li>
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
                                <h5 class="fw-bold mb-0">Tambah Foto Dokumentasi Baru</h5>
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

                            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="title" class="fw-semibold">Caption / Judul: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="title" id="title" class="form-control" placeholder="Contoh: Wisuda & Puncak YCF Fest" value="{{ old('title') }}" required>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="program_id" class="fw-semibold">Kategori Program: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <select name="program_id" id="program_id" class="form-select">
                                            <option value="">-- Hubungkan dengan Program (Opsional) --</option>
                                            @foreach($programs as $prog)
                                                <option value="{{ $prog->id }}" {{ old('program_id') == $prog->id ? 'selected' : '' }}>{{ $prog->nama }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted mt-1 d-block">Jika dikosongkan, dokumentasi akan dikategorikan sebagai "Official IHI".</small>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="gambar" class="fw-semibold">Foto Dokumentasi: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*" required>
                                        <small class="text-muted mt-1 d-block">Unggah file foto dokumentasi format PNG, JPG, JPEG, atau WebP (maksimal 4MB).</small>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-10 offset-lg-2">
                                        <button class="btn btn-primary" type="submit">Simpan Foto</button>
                                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-light ms-2">Batal</a>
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
