@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Analitik Publikasi & Leads</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('publications.index')}}">Publikasi</a></li>
                    <li class="breadcrumb-item">Analitik</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a class="btn btn-md btn-light border text-dark fw-bold" href="{{ route('publications.index') }}">
                            <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <!-- Row 1: KPI Cards -->
            <div class="row mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="card stretch stretch-full bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-white-50 mb-0">Total Views</h6>
                                <i class="far fa-eye fa-2x opacity-50"></i>
                            </div>
                            <h2 class="text-white fw-bold mb-0">{{ number_format($totalViews) }}</h2>
                            <p class="text-white-50 small mt-2 mb-0">Views across all publication listings</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card stretch stretch-full bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-white-50 mb-0">Total Downloads</h6>
                                <i class="fas fa-download fa-2x opacity-50"></i>
                            </div>
                            <h2 class="text-white fw-bold mb-0">{{ number_format($totalDownloads) }}</h2>
                            <p class="text-white-50 small mt-2 mb-0">PDF report download transactions logged</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Statistics Tables -->
            <div class="row mb-4">
                <!-- Top Downloaded Reports -->
                <div class="col-lg-6 mb-4">
                    <div class="card stretch stretch-full h-100">
                        <div class="card-header">
                            <h5 class="card-title">Top Downloaded Reports</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr class="border-b">
                                            <th>Judul Laporan</th>
                                            <th>Tahun</th>
                                            <th class="text-end">Downloads</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topDownloaded as $rep)
                                        <tr>
                                            <td><strong>{{ $rep->title }}</strong></td>
                                            <td>{{ $rep->year }}</td>
                                            <td class="text-end text-success fw-bold">{{ $rep->downloads }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Belum ada unduhan laporan.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Most Viewed Publications -->
                <div class="col-lg-6 mb-4">
                    <div class="card stretch stretch-full h-100">
                        <div class="card-header">
                            <h5 class="card-title">Most Viewed Publications</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr class="border-b">
                                            <th>Judul Publikasi</th>
                                            <th>Tipe</th>
                                            <th class="text-end">Views</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($mostViewed as $mv)
                                        <tr>
                                            <td><strong>{{ $mv->title }}</strong></td>
                                            <td><span class="badge bg-light text-dark border">{{ $mv->type->name ?? 'Unknown' }}</span></td>
                                            <td class="text-end text-primary fw-bold">{{ $mv->views }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Belum ada tayangan publikasi.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 3: Demographics -->
            <div class="row mb-4">
                <!-- Downloads per Program -->
                <div class="col-lg-6 mb-4">
                    <div class="card stretch stretch-full h-100">
                        <div class="card-header">
                            <h5 class="card-title">Downloads per Program Category</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr class="border-b">
                                            <th>Nama Program</th>
                                            <th class="text-end">Total Downloads</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>Institut Hijau Indonesia (Official IHI)</strong></td>
                                            <td class="text-end fw-semibold">{{ $ihiDownloads }}</td>
                                        </tr>
                                        @foreach($downloadsPerProgram as $dp)
                                        <tr>
                                            <td>{{ $dp->program_name }}</td>
                                            <td class="text-end fw-semibold">{{ $dp->total_downloads }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Downloads per Year -->
                <div class="col-lg-6 mb-4">
                    <div class="card stretch stretch-full h-100">
                        <div class="card-header">
                            <h5 class="card-title">Downloads per Publication Year</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr class="border-b">
                                            <th>Tahun Publikasi</th>
                                            <th class="text-end">Total Downloads</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($downloadsPerYear as $dy)
                                        <tr>
                                            <td><strong>{{ $dy->year }}</strong></td>
                                            <td class="text-end fw-semibold">{{ $dy->total_downloads }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">Tidak ada data tahun unduhan.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 4: Leads Database Logs -->
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Leads Database (Email Downloader Logs)</h5>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" width="100%">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="row" style="width: 60px;">No</th>
                                            <th>Nama Downloader</th>
                                            <th>Email</th>
                                            <th>Institusi</th>
                                            <th>Tujuan Penggunaan</th>
                                            <th>Laporan yang Diunduh</th>
                                            <th>Waktu Unduh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1 ?>
                                        @forelse ($leads as $lead)
                                        <tr>
                                            <td>{{$no++}}</td>
                                            <td><strong class="text-dark">{{ $lead->name }}</strong></td>
                                            <td><a href="mailto:{{ $lead->email }}" class="text-primary fw-semibold">{{ $lead->email }}</a></td>
                                            <td>{{ $lead->institution ?? '-' }}</td>
                                            <td>
                                                @if($lead->purpose)
                                                    <span class="text-wrap small text-muted" style="max-width: 250px; display: inline-block;">{{ $lead->purpose }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong class="small text-dark">{{ $lead->publication->title ?? 'N/A' }}</strong>
                                            </td>
                                            <td>
                                                <span class="text-muted small">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($lead->created_at)->translatedFormat('d M Y - H:i') }} WIB
                                                </span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data prospek pengunduh terdaftar.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if($leads->hasPages())
                        <div class="card-footer d-flex justify-content-center">
                            {{ $leads->links('pagination::bootstrap-5') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
