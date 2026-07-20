@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Edit Anggota Tim</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.teams.index')}}">Manajemen Tim</a></li>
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
                                <h5 class="fw-bold mb-0">Edit Profil Anggota Tim</h5>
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

                            <form action="{{ route('admin.teams.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="nama" class="fw-semibold">Nama Lengkap: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Chalid Muhammad" value="{{ old('nama', $member->nama) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="jabatan" class="fw-semibold">Jabatan / Peran: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="jabatan" id="jabatan" class="form-control" placeholder="Contoh: Direktur Eksekutif / Alumni GLI Batch 3 & PO GYM" value="{{ old('jabatan', $member->jabatan) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="kode" class="fw-semibold">Kategori Peran: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <select name="kode" id="kode" class="form-select" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <option value="pimpinan" {{ old('kode', $member->kode) == 'pimpinan' ? 'selected' : '' }}>Pimpinan & Dewan Pengarah</option>
                                            <option value="penggerak" {{ old('kode', $member->kode) == 'penggerak' ? 'selected' : '' }}>Tim Operasional & Penggerak</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="twitter" class="fw-semibold">Twitter Link (Opsional): </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="url" name="twitter" id="twitter" class="form-control" placeholder="Contoh: https://twitter.com/username" value="{{ old('twitter', $member->sosmed['twitter'] ?? '') }}">
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="facebook" class="fw-semibold">Facebook Link (Opsional): </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="url" name="facebook" id="facebook" class="form-control" placeholder="Contoh: https://facebook.com/username" value="{{ old('facebook', $member->sosmed['facebook'] ?? '') }}">
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="instagram" class="fw-semibold">Instagram Link (Opsional): </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="url" name="instagram" id="instagram" class="form-control" placeholder="Contoh: https://instagram.com/username" value="{{ old('instagram', $member->sosmed['instagram'] ?? '') }}">
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="linkedin" class="fw-semibold">LinkedIn Link (Opsional): </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="url" name="linkedin" id="linkedin" class="form-control" placeholder="Contoh: https://linkedin.com/in/username" value="{{ old('linkedin', $member->sosmed['linkedin'] ?? '') }}">
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-lg-2">
                                        <label class="fw-semibold">Foto Saat Ini: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="mb-2">
                                            <img src="{{ Str::startsWith($member->foto, 'http') || Str::startsWith($member->foto, 'img') ? asset($member->foto) : asset('storage/' . $member->foto) }}" alt="" style="height: 100px; width: 100px; object-fit: cover; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="foto" class="fw-semibold">Ganti Foto (Opsional): </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                        <small class="text-muted mt-1 d-block">Pilihlah file foto baru jika ingin mengganti foto saat ini (maksimal 3MB).</small>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-10 offset-lg-2">
                                        <button class="btn btn-primary" type="submit">Perbarui Anggota</button>
                                        <a href="{{ route('admin.teams.index') }}" class="btn btn-light ms-2">Batal</a>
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
