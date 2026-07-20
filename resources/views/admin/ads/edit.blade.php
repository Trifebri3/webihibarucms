@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Edit Iklan</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.ads.index')}}">Manajemen Iklan</a></li>
                    <li class="breadcrumb-item">Edit Iklan</li>
                </ul>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Form Edit Kampanye Iklan</h5>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <form action="{{ route('admin.ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label font-semibold">Judul Iklan (Opsional)</label>
                                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $ad->title) }}" placeholder="Contoh: Pendaftaran Green Leadership Indonesia Batch 4">
                                </div>

                                <div class="mb-3">
                                    <label for="banner" class="form-label font-semibold">Gambar Banner / Poster (Opsional, Isi jika ingin mengganti)</label>
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $ad->banner) }}" alt="Current Banner" class="img-thumbnail" style="max-height: 150px; object-fit: contain;">
                                        <div class="small text-muted mt-1">Banner Aktif Saat Ini</div>
                                    </div>
                                    <input type="file" class="form-control" id="banner" name="banner" accept="image/*">
                                    <div class="form-text text-muted">Format yang disarankan: JPG, PNG, WEBP. Maksimal ukuran file: 3 MB.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="text" class="form-label font-semibold">Keterangan / Deskripsi Singkat (Opsional)</label>
                                    <textarea class="form-control" id="text" name="text" rows="3" placeholder="Tulis deskripsi atau pesan singkat ajakan iklan di sini...">{{ old('text', $ad->text) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="link" class="form-label font-semibold">Tautan / Link Tindakan (Wajib)</label>
                                    <input type="url" class="form-control" id="link" name="link" value="{{ old('link', $ad->link) }}" placeholder="Contoh: https://program.instituthijauindonesia.or.id/register" required>
                                    <div class="form-text text-muted">Alamat URL tujuan ketika tombol klik ditekan (harus menyertakan http:// atau https://).</div>
                                </div>

                                <div class="mb-4 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $ad->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label font-semibold" for="is_active">Aktifkan Iklan (Ditampilkan jika dicentang)</label>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    <a href="{{ route('admin.ads.index') }}" class="btn btn-light">Batal</a>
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
