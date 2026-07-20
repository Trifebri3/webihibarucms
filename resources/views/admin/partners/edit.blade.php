@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Edit Partner</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('viewPartners')}}">Partner / Kolaborasi</a></li>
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
                                <h5 class="fw-bold mb-0">Edit Partner / Kolaborasi</h5>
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

                            <form action="{{ route('updatePartner', $partner->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="nama" class="fw-semibold">Nama Partner: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Green Leadership Indonesia" value="{{ old('nama', $partner->nama) }}" required>
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-2">
                                        <label for="link" class="fw-semibold">Website Link (Opsional): </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="url" name="link" id="link" class="form-control" placeholder="Contoh: https://greenleadership.or.id" value="{{ old('link', $partner->link) }}">
                                    </div>
                                </div>

                                <div class="row mb-4 align-items-start">
                                    <div class="col-lg-2 pt-2">
                                        <label for="logo" class="fw-semibold">Logo Partner: </label>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="mb-3">
                                            <p class="text-muted mb-1">Logo Saat Ini:</p>
                                            <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->nama }}" style="max-height: 80px; max-width: 180px; object-fit: contain; border: 1px solid #ddd; padding: 5px; border-radius: 4px; background: #f9f9f9;">
                                        </div>
                                        <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                                        <small class="text-muted mt-1 d-block">Pilihlah file baru hanya jika Anda ingin mengganti logo saat ini (format PNG, JPG, JPEG, maks 2MB).</small>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-10 offset-lg-2">
                                        <button class="btn btn-primary" type="submit">Perbarui Partner</button>
                                        <a href="{{ route('viewPartners') }}" class="btn btn-light ms-2">Batal</a>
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
