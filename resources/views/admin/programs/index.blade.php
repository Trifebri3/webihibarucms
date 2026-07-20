@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Program Gerakan</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Program Gerakan</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a class="btn btn-md btn-light-brand" href="{{route('viewTambahProgram')}}">
                            <i class="fas fa-plus fa-sm"></i>
                            <span>Tambah Program</span>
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
                        <div class="card-header">
                            <h5 class="card-title">Daftar Program Gerakan</h5>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            @if(session('success'))
                            <div class="alert alert-success m-3">
                                {{ session('success') }}
                            </div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="row">No</th>
                                            <th>Nama Program</th>
                                            <th>Deskripsi Singkat</th>
                                            <th>Logo</th>
                                            <th>Gambar Latar</th>
                                            <th>Tautan / Link</th>
                                            <th class="text-center">Bahasa</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1 ?>
                                        @forelse ($programs as $p)
                                        <tr>
                                            <td>{{$no++}}</td>
                                            <td><strong>{{ $p->nama }}</strong></td>
                                            <td>{{ Str::limit($p->deskripsi, 60) }}</td>
                                            <td>
                                                <img src="{{ asset('storage/' . $p->logo) }}" alt="Logo" style="max-height: 40px; max-width: 40px; object-fit: contain; border-radius: 50%; background: #eee; padding: 2px;">
                                            </td>
                                            <td>
                                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="Bg" style="max-height: 40px; width: 60px; object-fit: cover; border-radius: 4px;">
                                            </td>
                                            <td><code>{{ $p->link }}</code></td>
                                            <td class="text-center">
                                                @if(!empty($p->nama_en) && !empty($p->deskripsi_en))
                                                <span class="badge bg-light-success text-success" style="font-weight: 600; font-size: 0.75rem; padding: 6px 12px; border-radius: 6px;">2 Bahasa</span>
                                                @else
                                                <span class="badge bg-light-warning text-warning" style="font-weight: 600; font-size: 0.75rem; padding: 6px 12px; border-radius: 6px;">1 Bahasa (ID)</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('viewEditProgram', $p->id) }}" class="btn btn-sm btn-light-brand">Edit</a>
                                                    <a href="{{ route('hapusProgram', $p->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus program ini beserta seluruh gambarnya?')">Hapus</a>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">Belum ada data program gerakan.</td>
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
