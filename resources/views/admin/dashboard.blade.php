@extends('layouts.app')

@section('title', 'Dashboard Admin - SIAP')
@section('page-title', 'Dashboard Admin')

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.aspirasi') }}">
            <i class="fas fa-list"></i> List Aspirasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.histori') }}">
            <i class="fas fa-history"></i> Histori
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.kategori') }}">
            <i class="fas fa-tags"></i> Kategori
        </a>
    </li>
    <li class="nav-item">
    <a class="nav-link" href="{{ route('admin.siswa') }}">
        <i class="fas fa-users"></i> Kelola Siswa
    </a>
</li>
</ul>
@endsection

@section('content')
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
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('admin.aspirasi') }}" class="btn btn-primary w-100 p-3">
                            <i class="fas fa-list fa-2x mb-2"></i>
                            <div class="fw-bold">Lihat Semua Aspirasi</div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('admin.aspirasi', ['status' => 'Menunggu']) }}" class="btn btn-warning w-100 p-3">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <div class="fw-bold">Aspirasi Menunggu</div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('admin.kategori') }}" class="btn btn-info w-100 p-3">
                            <i class="fas fa-tags fa-2x mb-2"></i>
                            <div class="fw-bold">Kelola Kategori</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
