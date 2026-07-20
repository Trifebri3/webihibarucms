@extends('admin.layout.master')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Publications Center</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('viewDashboard')}}">Home</a></li>
                    <li class="breadcrumb-item">Publications Center</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <!-- Quick Link Buttons to dynamic lookups and analytics -->
                        <a class="btn btn-md btn-light border text-dark fw-bold" href="{{ route('publications.analytics') }}">
                            <i class="fas fa-chart-line fa-sm me-1 text-success"></i>
                            <span>Analitik & Leads</span>
                        </a>
                        <a class="btn btn-md btn-light border text-dark fw-bold" href="{{ route('publication-types.index') }}">
                            <i class="fas fa-tags fa-sm me-1 text-info"></i>
                            <span>Tipe Publikasi</span>
                        </a>
                        <a class="btn btn-md btn-light border text-dark fw-bold" href="{{ route('publication-subprograms.index') }}">
                            <i class="fas fa-project-diagram fa-sm me-1 text-primary"></i>
                            <span>Sub-Program</span>
                        </a>
                        <a class="btn btn-md btn-light-brand" href="{{ route('publications.create') }}">
                            <i class="fas fa-plus fa-sm"></i>
                            <span>Tambah Publikasi</span>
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
                            <h5 class="card-title">Daftar Repositori Publikasi</h5>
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
                                            <th>Judul Publikasi</th>
                                            <th>Tipe</th>
                                            <th>Program / Sub-Program</th>
                                            <th>Banner Cover</th>
                                            <th>Status</th>
                                            <th>Statistik</th>
                                            <th class="text-center">Bahasa</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1 ?>
                                        @forelse ($publications as $p)
                                        <tr>
                                            <td>{{$no++}}</td>
                                            <td>
                                                <strong>{{ $p->title }}</strong>
                                                <div class="text-muted mt-1" style="font-size: 0.8rem;">
                                                    Tahun: <strong class="text-dark">{{ $p->year }}</strong> |
                                                    Author: <strong class="text-dark">{{ $p->author ?? '-' }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.75rem;">
                                                    {{ $p->type->name ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-success">{{ $p->program->nama ?? 'Official IHI (Umum)' }}</div>
                                                @if($p->subprogram)
                                                    <div class="text-muted small"><i class="fas fa-caret-right me-1"></i>{{ $p->subprogram->name }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                <img src="{{ asset('storage/' . $p->banner) }}" alt="Banner" style="max-height: 40px; width: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    @if($p->is_pinned)
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.65rem;">PINNED</span>
                                                    @endif
                                                    @if($p->is_featured)
                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size: 0.65rem;">FEATURED</span>
                                                    @endif
                                                    @if(!$p->is_pinned && !$p->is_featured)
                                                        <span class="badge bg-light text-muted border" style="font-size: 0.65rem;">STANDAR</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem;">
                                                    <div><i class="far fa-eye text-primary me-1"></i> {{ $p->views }} Views</div>
                                                    @if($p->pdf_file)
                                                        <div><i class="fas fa-download text-success me-1"></i> {{ $p->downloads }} Downloads</div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if(!empty($p->title_en) && !empty($p->description_en))
                                                <span class="badge bg-light-success text-success" style="font-weight: 600; font-size: 0.75rem; padding: 6px 12px; border-radius: 6px;">2 Bahasa</span>
                                                @else
                                                <span class="badge bg-light-warning text-warning" style="font-weight: 600; font-size: 0.75rem; padding: 6px 12px; border-radius: 6px;">1 Bahasa (ID)</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    @if($p->pdf_file)
                                                    <a href="{{ route('publications.downloads', $p->id) }}" class="btn btn-sm btn-info text-white" title="Lihat Leads Unduhan">Leads</a>
                                                    @endif
                                                    <a href="{{ route('publications.edit', $p->id) }}" class="btn btn-sm btn-light-brand">Edit</a>
                                                    <form action="{{ route('publications.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus publikasi ini beserta seluruh file PDF dan gambarnya?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">Belum ada data repositori publikasi.</td>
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
