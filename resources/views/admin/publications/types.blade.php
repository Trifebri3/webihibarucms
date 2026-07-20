@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Tipe Publikasi</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('publications.index')}}">Publikasi</a></li>
                    <li class="breadcrumb-item">Tipe</li>
                </ul>
            </div>
        </div>
        <!-- [ page-header ] end -->
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <!-- Form Add / Edit Type -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">{{ isset($type) ? 'Edit Tipe Publikasi' : 'Tambah Tipe Publikasi' }}</h5>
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

                            <form action="{{ isset($type) ? route('publication-types.update', $type->id) : route('publication-types.store') }}" method="POST">
                                @csrf
                                @if(isset($type))
                                    @method('PUT')
                                @endif
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Nama Tipe Publikasi *</label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Contoh: Report, Paper, Book" value="{{ old('name', $type->name ?? '') }}" required>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary w-100">{{ isset($type) ? 'Perbarui Tipe' : 'Simpan Tipe' }}</button>
                                    @if(isset($type))
                                        <a href="{{ route('publication-types.index') }}" class="btn btn-light w-100 mt-2">Batal</a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Types List Table -->
                <div class="col-lg-8">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Daftar Tipe Publikasi</h5>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            @if(session('success'))
                            <div class="alert alert-success m-3">
                                {{ session('success') }}
                            </div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" width="100%">
                                    <thead>
                                        <tr class="border-b">
                                            <th style="width: 80px;">No</th>
                                            <th>Nama Tipe</th>
                                            <th>Slug</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1 ?>
                                        @forelse ($types as $t)
                                        <tr>
                                            <td>{{$no++}}</td>
                                            <td><strong>{{ $t->name }}</strong></td>
                                            <td><code>{{ $t->slug }}</code></td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('publication-types.edit', $t->id) }}" class="btn btn-sm btn-light-brand">Edit</a>
                                                    <form action="{{ route('publication-types.destroy', $t->id) }}" method="POST" onsubmit="return window.confirm('Apakah Anda yakin ingin menghapus tipe publikasi ini? Semua publikasi terkait tipe ini juga akan terhapus.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4">Belum ada tipe publikasi. Tambahkan tipe publikasi baru.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
