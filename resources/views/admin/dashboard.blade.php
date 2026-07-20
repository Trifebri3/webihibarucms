@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Dashboard</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex d-md-none">
                        <a href="javascript:void(0)" class="page-header-right-close-toggle">
                            <i class="feather-arrow-left me-2"></i>
                            <span>Back</span>
                        </a>
                    </div>
                </div>
                <div class="d-md-none d-flex align-items-center">
                    <a href="javascript:void(0)" class="page-header-right-open-toggle">
                        <i class="feather-align-right fs-20"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <!-- [Invoices Awaiting Payment] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full bg-primary">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-white">
                                            <span class="counter">{{ $publishCount }} Berita</span>
                                        </div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line text-white">Semua Berita</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Invoices Awaiting Payment] end -->
                <!-- [Converted Leads] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full bg-danger">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <img src="{{asset('img/logo-program/Logo-Civic.png')}}" class="img-fluid" alt="">
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-white">
                                            <span class="counter">{{ $beritaCivic }} Berita</span>
                                        </div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line text-white">Civic Education</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Converted Leads] end -->
                <!-- [Projects In Progress] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full bg-success">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <img src="{{asset('img/logo-program/Logo-GLI.png')}}" class="img-fluid" alt="">
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-white">
                                            <span class="counter">{{ $beritaGLI }} Berita</span>
                                        </div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line text-white">Green Leadership Indonesia</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Projects In Progress] end -->
                <!-- [Conversion Rate] start -->
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <div class="d-flex gap-4 align-items-center">
                                    <div class="avatar-text avatar-lg bg-gray-200">
                                        <i class="feather-activity"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-dark">
                                            <span class="counter">{{ $publikasiIHI }} Berita</span>
                                        </div>
                                        <h3 class="fs-13 fw-semibold text-truncate-1-line">Publikasi IHI</h3>
                                    </div>
                                </div>
                                <a href="javascript:void(0);" class="">
                                    <i class="feather-more-vertical"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- [Conversion Rate] end -->

            </div>

            <!-- [ Visitor Analytics Overview ] start -->
            <div class="row">
                <div class="col-12">
                    <h4 class="fw-bold mb-4 mt-2" style="font-family: 'Outfit', sans-serif; color: #1e293b;">Analitik Pengunjung</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full border-0 mb-4 shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border-radius: 12px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="text-white-50 text-uppercase fs-11 fw-bold mb-0" style="letter-spacing: 1px;">Total Kunjungan</h6>
                                <i class="fas fa-eye fs-20 text-white-50"></i>
                            </div>
                            <h2 class="fw-extrabold mb-1 text-white" style="font-family: 'Outfit', sans-serif;">{{ number_format($totalViews) }}</h2>
                            <p class="text-white-50 fs-12 mb-0">Total tayangan halaman publik</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full border-0 mb-4 shadow-sm" style="background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%); border-radius: 12px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="text-white-50 text-uppercase fs-11 fw-bold mb-0" style="letter-spacing: 1px;">Pengunjung Unik</h6>
                                <i class="fas fa-users fs-20 text-white-50"></i>
                            </div>
                            <h2 class="fw-extrabold mb-1 text-white" style="font-family: 'Outfit', sans-serif;">{{ number_format($uniqueVisitors) }}</h2>
                            <p class="text-white-50 fs-12 mb-0">Berdasarkan identitas sesi unik</p>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full border-0 mb-4 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="text-white-50 text-uppercase fs-11 fw-bold mb-0" style="letter-spacing: 1px;">Kunjungan Hari Ini</h6>
                                <i class="fas fa-calendar-day fs-20 text-white-50"></i>
                            </div>
                            <h2 class="fw-extrabold mb-1 text-white" style="font-family: 'Outfit', sans-serif;">{{ number_format($todayViews) }}</h2>
                            <p class="text-white-50 fs-12 mb-0">Views terdaftar hari ini</p>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6">
                    <div class="card stretch stretch-full border-0 mb-4 shadow-sm" style="background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); border-radius: 12px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="text-white-50 text-uppercase fs-11 fw-bold mb-0" style="letter-spacing: 1px;">Unik Hari Ini</h6>
                                <i class="fas fa-user-check fs-20 text-white-50"></i>
                            </div>
                            <h2 class="fw-extrabold mb-1 text-white" style="font-family: 'Outfit', sans-serif;">{{ number_format($todayUnique) }}</h2>
                            <p class="text-white-50 fs-12 mb-0">Pengunjung unik hari ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tren Kunjungan Harian -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card stretch stretch-full border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-header py-4 px-4 border-bottom-0 d-flex justify-content-between align-items-center bg-white" style="border-radius: 12px 12px 0 0;">
                            <div>
                                <h5 class="card-title mb-1 fw-bold" style="font-family: 'Outfit', sans-serif; color: #1e293b;">Tren Kunjungan Harian</h5>
                                <p class="text-muted fs-12 mb-0">Grafik data kunjungan dan pengunjung unik selama 30 hari terakhir</p>
                            </div>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div id="visitorTrendChart" style="min-height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Halaman Terpopuler & Rujukan -->
            <div class="row">
                <div class="col-xl-6 mb-4">
                    <div class="card stretch stretch-full border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header py-4 px-4 bg-white border-bottom-0">
                            <h5 class="card-title mb-1 fw-bold" style="font-family: 'Outfit', sans-serif; color: #1e293b;">Halaman Terpopuler</h5>
                            <p class="text-muted fs-12 mb-0">Halaman publik yang paling sering dikunjungi</p>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted uppercase fs-10 fw-bold">
                                        <tr>
                                            <th class="ps-4 py-3">Path Halaman</th>
                                            <th class="text-end pe-4 py-3">Total Kunjungan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topPages as $page)
                                        <tr>
                                            <td class="ps-4 py-3 text-dark fw-medium">{{ $page->path }}</td>
                                            <td class="text-end pe-4 py-3 fw-bold text-primary">{{ number_format($page->views) }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">Belum ada data kunjungan.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 mb-4">
                    <div class="card stretch stretch-full border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header py-4 px-4 bg-white border-bottom-0">
                            <h5 class="card-title mb-1 fw-bold" style="font-family: 'Outfit', sans-serif; color: #1e293b;">Sumber Rujukan (Referrers)</h5>
                            <p class="text-muted fs-12 mb-0">Website asal pengunjung sebelum masuk ke situs Anda</p>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted uppercase fs-10 fw-bold">
                                        <tr>
                                            <th class="ps-4 py-3">Website Rujukan</th>
                                            <th class="text-end pe-4 py-3">Total Hits</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($referrers as $ref)
                                        <tr>
                                            <td class="ps-4 py-3 text-dark fw-medium text-truncate" style="max-width: 280px;">
                                                @if(str_starts_with($ref->referer, 'http'))
                                                    <a href="{{ $ref->referer }}" target="_blank" class="text-decoration-none text-dark">{{ parse_url($ref->referer, PHP_URL_HOST) ?? $ref->referer }}</a>
                                                @else
                                                    {{ $ref->referer }}
                                                @endif
                                            </td>
                                            <td class="text-end pe-4 py-3 fw-bold text-success">{{ number_format($ref->count) }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">Belum ada data rujukan.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Distribusi Teknologi -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card stretch stretch-full border-0 shadow-sm h-100" style="border-radius: 12px;">
                        <div class="card-header py-4 px-4 bg-white border-bottom-0">
                            <h5 class="card-title mb-0 fw-bold" style="font-family: 'Outfit', sans-serif; color: #1e293b;">Tipe Perangkat</h5>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center pb-4">
                            @if(count($deviceCounts) > 0)
                                <div id="deviceChart"></div>
                            @else
                                <p class="text-muted fs-12 mb-0">Tidak ada data perangkat.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card stretch stretch-full border-0 shadow-sm h-100" style="border-radius: 12px;">
                        <div class="card-header py-4 px-4 bg-white border-bottom-0">
                            <h5 class="card-title mb-0 fw-bold" style="font-family: 'Outfit', sans-serif; color: #1e293b;">Browser Terbanyak</h5>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center pb-4">
                            @if(count($browserCounts) > 0)
                                <div id="browserChart"></div>
                            @else
                                <p class="text-muted fs-12 mb-0">Tidak ada data browser.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card stretch stretch-full border-0 shadow-sm h-100" style="border-radius: 12px;">
                        <div class="card-header py-4 px-4 bg-white border-bottom-0">
                            <h5 class="card-title mb-0 fw-bold" style="font-family: 'Outfit', sans-serif; color: #1e293b;">Sistem Operasi (OS)</h5>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center pb-4">
                            @if(count($platformCounts) > 0)
                                <div id="osChart"></div>
                            @else
                                <p class="text-muted fs-12 mb-0">Tidak ada data sistem operasi.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Visitor Analytics Overview ] end -->

        </div>
        <!-- [ Main Content ] end -->
    </div>
    <!-- [ Footer ] start -->
    @include('admin.layout.footer')
    <!-- [ Footer ] end -->
</main>

<!-- ApexCharts Script Initialization -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Line/Area Chart for Visitor Trend
    const trendOptions = {
        chart: {
            height: 350,
            type: 'area',
            toolbar: { show: false },
            fontFamily: 'Outfit, sans-serif'
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2.5 },
        series: [
            { name: 'Kunjungan Halaman', data: @json($chartViews) },
            { name: 'Pengunjung Unik', data: @json($chartVisitors) }
        ],
        xaxis: {
            categories: @json($chartDates),
            labels: {
                rotate: -45,
                style: { colors: '#64748b', fontSize: '11px' }
            }
        },
        colors: ['#4f46e5', '#10b981'],
        grid: { borderColor: '#f1f5f9' },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.3,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        tooltip: { x: { format: 'dd MMM' } }
    };
    new ApexCharts(document.querySelector("#visitorTrendChart"), trendOptions).render();

    // 2. Device Donut Chart
    @if(count($deviceCounts) > 0)
    const deviceOptions = {
        chart: { type: 'donut', height: 260, fontFamily: 'Outfit, sans-serif' },
        series: @json($deviceCounts),
        labels: @json($deviceLabels),
        colors: ['#4f46e5', '#06b6d4', '#f43f5e'],
        legend: { position: 'bottom' },
        dataLabels: { enabled: true, formatter: val => val.toFixed(1) + "%" }
    };
    new ApexCharts(document.querySelector("#deviceChart"), deviceOptions).render();
    @endif

    // 3. Browser Pie Chart
    @if(count($browserCounts) > 0)
    const browserOptions = {
        chart: { type: 'pie', height: 260, fontFamily: 'Outfit, sans-serif' },
        series: @json($browserCounts),
        labels: @json($browserLabels),
        colors: ['#10b981', '#7c3aed', '#06b6d4', '#3b82f6', '#f43f5e'],
        legend: { position: 'bottom' },
        dataLabels: { enabled: true }
    };
    new ApexCharts(document.querySelector("#browserChart"), browserOptions).render();
    @endif

    // 4. OS Donut Chart
    @if(count($platformCounts) > 0)
    const osOptions = {
        chart: { type: 'donut', height: 260, fontFamily: 'Outfit, sans-serif' },
        series: @json($platformCounts),
        labels: @json($platformLabels),
        colors: ['#3b82f6', '#7c3aed', '#10b981', '#f43f5e', '#64748b'],
        legend: { position: 'bottom' },
        dataLabels: { enabled: true, formatter: val => val.toFixed(1) + "%" }
    };
    new ApexCharts(document.querySelector("#osChart"), osOptions).render();
    @endif
});
</script>
@endsection