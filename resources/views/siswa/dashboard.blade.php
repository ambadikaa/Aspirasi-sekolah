@extends('layouts.app')

@section('title', 'Dashboard Siswa - SIAP')
@section('page-title', 'Dashboard Siswa')

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('siswa.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.aspirasi.create') }}">
            <i class="fas fa-plus-circle"></i> Buat Aspirasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.aspirasi') }}">
            <i class="fas fa-list"></i> Aspirasi Saya
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.status') }}">
            <i class="fas fa-info-circle"></i> Status Penyelesaian
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.histori') }}">
            <i class="fas fa-history"></i> Histori
        </a>
    </li>
</ul>
@endsection

@section('content')
<!-- Welcome Message -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body p-4">
                <h4 class="mb-2">Selamat Datang, {{ Auth::user()->username }}!</h4>
                <p class="mb-0">NIS: {{ Auth::user()->nis }} | Kelas: {{ Auth::user()->kelas }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Aspirasi</div>
                        <div class="h5 mb-0 fw-bold">{{ $totalAspirasi }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Menunggu</div>
                        <div class="h5 mb-0 fw-bold">{{ $aspirasiMenunggu }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Proses</div>
                        <div class="h5 mb-0 fw-bold">{{ $aspirasiProses }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-spinner fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Selesai</div>
                        <div class="h5 mb-0 fw-bold">{{ $aspirasiSelesai }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary w-100 p-3">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                            <div class="fw-bold">Buat Aspirasi Baru</div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('siswa.status') }}" class="btn btn-info w-100 p-3">
                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                            <div class="fw-bold">Lihat Status</div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('siswa.histori') }}" class="btn btn-secondary w-100 p-3">
                            <i class="fas fa-history fa-2x mb-2"></i>
                            <div class="fw-bold">Lihat Histori</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Aspirasi -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-clock me-2"></i>Aspirasi Terbaru</h6>
            </div>
            <div class="card-body">
                @if($recentAspirasi->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAspirasi as $item)
                                    <tr>
                                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                        <td><span class="badge bg-info">{{ $item->kategori->ket_kategori }}</span></td>
                                        <td>{{ $item->lokasi }}</td>
                                        <td>
                                            @if($item->status == 'Menunggu')
                                                <span class="badge badge-status bg-warning">Menunggu</span>
                                            @elseif($item->status == 'Proses')
                                                <span class="badge badge-status bg-primary">Proses</span>
                                            @else
                                                <span class="badge badge-status bg-success">Selesai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('siswa.aspirasi.detail', $item->id_aspirasi) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada aspirasi</p>
                        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Buat Aspirasi Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
    }
</style>
@endpush
@endsection
