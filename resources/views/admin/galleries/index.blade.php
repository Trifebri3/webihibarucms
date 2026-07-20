@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Galeri Foto</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Galeri Foto</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a class="btn btn-md btn-light-brand" href="{{ route('admin.galleries.create') }}">
                            <i class="fas fa-plus fa-sm"></i>
                            <span>Tambah Foto Galeri</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title mb-0">Daftar Foto Dokumentasi</h5>
                            <form action="{{ route('admin.galleries.index') }}" method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari caption..." value="{{ $search }}">
                                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                            </form>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            @if(session('success'))
                            <div class="alert alert-success m-3">
                                {{ session('success') }}
                            </div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" width="100%" cellspacing="0">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="col" style="width: 80px;">No</th>
                                            <th scope="col" style="width: 150px;">Foto</th>
                                            <th scope="col">Caption / Judul</th>
                                            <th scope="col">Program Kerja</th>
                                            <th scope="col" style="width: 200px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($galleries as $index => $gal)
                                        <tr>
                                            <td>{{ $galleries->firstItem() + $index }}</td>
                                            <td>
                                                <img src="{{ Str::startsWith($gal->gambar, 'http') || Str::startsWith($gal->gambar, 'img') ? asset($gal->gambar) : asset('storage/' . $gal->gambar) }}" alt="" style="height: 60px; width: 100px; object-fit: cover; border-radius: 4px;">
                                            </td>
                                            <td><strong>{{ $gal->title }}</strong></td>
                                            <td>
                                                @if($gal->program)
                                                <span class="badge bg-primary text-white">{{ $gal->program->nama }}</span>
                                                @else
                                                <span class="badge bg-secondary text-white">Official IHI</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.galleries.edit', $gal->id) }}" class="btn btn-sm btn-light-brand">Edit</a>
                                                    <form action="{{ route('admin.galleries.destroy', $gal->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto galeri ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">Belum ada data foto galeri.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3">
                                {{ $galleries->appends(['search' => $search])->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
