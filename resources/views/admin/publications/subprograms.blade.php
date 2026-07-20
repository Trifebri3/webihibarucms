@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Sub-Program Publikasi</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('publications.index')}}">Publikasi</a></li>
                    <li class="breadcrumb-item">Sub-Program</li>
                </ul>
            </div>
        </div>
        <!-- [ page-header ] end -->
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <!-- Form Add / Edit Subprogram -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">{{ isset($subprogram) ? 'Edit Sub-Program' : 'Tambah Sub-Program' }}</h5>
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

                            <form action="{{ isset($subprogram) ? route('publication-subprograms.update', $subprogram->id) : route('publication-subprograms.store') }}" method="POST">
                                @csrf
                                @if(isset($subprogram))
                                    @method('PUT')
                                @endif
                                <div class="mb-3">
                                    <label for="program_id" class="form-label fw-semibold">Program Utama *</label>
                                    <select class="form-select" name="program_id" id="program_id" required>
                                        <option value="" disabled selected>-- Pilih Program --</option>
                                        @foreach($programs as $prog)
                                            <option value="{{ $prog->id }}" {{ (old('program_id', $subprogram->program_id ?? '') == $prog->id) ? 'selected' : '' }}>
                                                {{ $prog->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Nama Sub-Program *</label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Contoh: Research, Capacity Building" value="{{ old('name', $subprogram->name ?? '') }}" required>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary w-100">{{ isset($subprogram) ? 'Perbarui Sub-Program' : 'Simpan Sub-Program' }}</button>
                                    @if(isset($subprogram))
                                        <a href="{{ route('publication-subprograms.index') }}" class="btn btn-light w-100 mt-2">Batal</a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Subprograms List Table -->
                <div class="col-lg-8">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Daftar Sub-Program</h5>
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
                                            <th>Program Induk</th>
                                            <th>Nama Sub-Program</th>
                                            <th>Slug</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1 ?>
                                        @forelse ($subprograms as $s)
                                        <tr>
                                            <td>{{$no++}}</td>
                                            <td><span class="badge bg-success-subtle text-success">{{ $s->program->nama ?? 'Official IHI' }}</span></td>
                                            <td><strong>{{ $s->name }}</strong></td>
                                            <td><code>{{ $s->slug }}</code></td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('publication-subprograms.edit', $s->id) }}" class="btn btn-sm btn-light-brand">Edit</a>
                                                    <form action="{{ route('publication-subprograms.destroy', $s->id) }}" method="POST" onsubmit="return window.confirm('Apakah Anda yakin ingin menghapus sub-program ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">Belum ada sub-program. Tambahkan sub-program baru.</td>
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
