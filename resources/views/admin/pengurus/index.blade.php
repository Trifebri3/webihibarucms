@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Manajemen Tim</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Anggota Tim</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a class="btn btn-md btn-light-brand" href="{{ route('admin.teams.create') }}">
                            <i class="fas fa-plus fa-sm"></i>
                            <span>Tambah Anggota Tim</span>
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
                            <h5 class="card-title mb-0">Daftar Pimpinan & Penggerak</h5>
                            <form action="{{ route('admin.teams.index') }}" method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama/jabatan..." value="{{ $search }}">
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
                                            <th scope="col" style="width: 120px;">Foto</th>
                                            <th scope="col">Nama Lengkap</th>
                                            <th scope="col">Jabatan</th>
                                            <th scope="col">Kategori</th>
                                            <th scope="col" style="width: 200px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($team as $index => $member)
                                        <tr>
                                            <td>{{ $team->firstItem() + $index }}</td>
                                            <td>
                                                <img src="{{ Str::startsWith($member->foto, 'http') || Str::startsWith($member->foto, 'img') ? asset($member->foto) : asset('storage/' . $member->foto) }}" alt="" style="height: 60px; width: 60px; object-fit: cover; border-radius: 50%;">
                                            </td>
                                            <td><strong>{{ $member->nama }}</strong></td>
                                            <td>{{ $member->jabatan }}</td>
                                            <td>
                                                @if($member->kode == 'pimpinan')
                                                <span class="badge bg-success text-white">Pimpinan & Dewan</span>
                                                @else
                                                <span class="badge bg-secondary text-white">Tim Penggerak</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.teams.edit', $member->id) }}" class="btn btn-sm btn-light-brand">Edit</a>
                                                    <form action="{{ route('admin.teams.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota tim ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">Belum ada data anggota tim.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3">
                                {{ $team->appends(['search' => $search])->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
