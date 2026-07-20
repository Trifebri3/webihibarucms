@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Edit Foto Galeri</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.galleries.index')}}">Galeri Foto</a></li>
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
                                <h5 class="fw-bold mb-0">Edit Foto Dokumentasi</h5>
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

                            <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="title" class="fw-semibold">Caption / Judul: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="title" id="title" class="form-control" placeholder="Contoh: Wisuda & Puncak YCF Fest" value="{{ old('title', $gallery->title) }}" required>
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
                                                <option value="{{ $prog->id }}" {{ old('program_id', $gallery->program_id) == $prog->id ? 'selected' : '' }}>{{ $prog->nama }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted mt-1 d-block">Jika dikosongkan, dokumentasi akan dikategorikan sebagai "Official IHI".</small>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-lg-2">
                                        <label class="fw-semibold">Foto Saat Ini: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="mb-2">
                                            <img src="{{ Str::startsWith($gallery->gambar, 'http') || Str::startsWith($gallery->gambar, 'img') ? asset($gallery->gambar) : asset('storage/' . $gallery->gambar) }}" alt="" style="max-height: 150px; border-radius: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="gambar" class="fw-semibold">Ganti Foto (Opsional): </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                                        <small class="text-muted mt-1 d-block">Pilihlah file foto baru jika ingin mengganti foto saat ini (maksimal 4MB).</small>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-10 offset-lg-2">
                                        <button class="btn btn-primary" type="submit">Perbarui Foto</button>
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
