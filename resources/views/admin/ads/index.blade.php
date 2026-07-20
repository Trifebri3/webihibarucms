@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Manajemen Iklan Popup</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Manajemen Iklan</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a class="btn btn-md btn-light-brand" href="{{route('admin.ads.create')}}">
                            <i class="fas fa-plus fa-sm"></i>
                            <span>Tambah Iklan Baru</span>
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
                            <h5 class="card-title">Daftar Kampanye Iklan</h5>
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
                                            <th>Banner</th>
                                            <th>Judul & Teks</th>
                                            <th>Link Tujuan</th>
                                            <th>Status</th>
                                            <th class="text-center">Views</th>
                                            <th class="text-center">Clicks</th>
                                            <th class="text-center">CTR</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1 ?>
                                        @forelse ($ads as $ad)
                                        <tr>
                                            <td>{{$no++}}</td>
                                            <td>
                                                <img src="{{ asset('storage/' . $ad->banner) }}" alt="Banner" style="max-height: 50px; width: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                                            </td>
                                            <td>
                                                <strong>{{ $ad->title ?? '-' }}</strong>
                                                <div class="small text-muted" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    {{ $ad->text ?? '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ $ad->link }}" target="_blank" class="text-primary small" style="max-width: 150px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    {{ $ad->link }}
                                                </a>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.ads.toggleStatus', $ad->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ $ad->is_active ? 'btn-light-success text-success' : 'btn-light-danger text-danger' }}" style="font-size: 0.75rem; font-weight: 600;">
                                                        {{ $ad->is_active ? 'Aktif' : 'Non-aktif' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-center font-bold">{{ number_format($ad->views) }}</td>
                                            <td class="text-center font-bold">{{ number_format($ad->clicks) }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-light-primary text-primary" style="font-size: 0.8rem;">
                                                    {{ $ad->views > 0 ? round(($ad->clicks / $ad->views) * 100, 1) . '%' : '0%' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.ads.edit', $ad->id) }}" class="btn btn-sm btn-light-brand">Edit</a>
                                                    <form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus iklan ini beserta seluruh gambarnya?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data kampanye iklan popup. Silakan tambah baru.</td>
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
