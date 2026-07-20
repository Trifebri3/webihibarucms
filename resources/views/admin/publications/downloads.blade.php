@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Data Unduhan Laporan</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('publications.index')}}">Publikasi Lainnya</a></li>
                    <li class="breadcrumb-item">Data Unduhan</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a class="btn btn-md btn-light border text-dark fw-bold" href="{{ route('publications.index') }}">
                            <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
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
                        <div class="card-header d-flex flex-column align-items-start gap-2 py-4">
                            <h5 class="card-title mb-0">Leads Unduhan Laporan</h5>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                Laporan: <strong class="text-dark">{{ $publication->title }}</strong>
                            </p>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="row" style="width: 80px;">No</th>
                                            <th>Nama Pengunduh</th>
                                            <th>Email Pengunduh</th>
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
                                            <td>
                                                <span class="text-muted">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($lead->created_at)->translatedFormat('d M Y - H:i:s') }} WIB
                                                </span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5">Belum ada pengunduh untuk laporan ini.</td>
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
