@extends('layouts.app')

@section('title', 'Detail Aspirasi - SIAP')
@section('page-title', 'Detail Aspirasi')

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.aspirasi.create') }}">
            <i class="fas fa-plus-circle"></i> Buat Aspirasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('siswa.aspirasi') }}">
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
<div class="mb-3">
    <a href="{{ route('siswa.aspirasi') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <!-- Detail Aspirasi -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Aspirasi</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-{{ $aspirasi->status == 'Selesai' ? 'success' : ($aspirasi->status == 'Proses' ? 'primary' : 'warning') }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Status:</strong>
                            @if($aspirasi->status == 'Menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($aspirasi->status == 'Proses')
                                <span class="badge bg-primary">Proses</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </div>
                        <div>
                            <i class="fas fa-calendar me-1"></i>
                            {{ $aspirasi->created_at->format('d F Y, H:i') }} WIB
                        </div>
                    </div>
                </div>

                <table class="table table-borderless">
                    <tr>
                        <th width="200">ID Aspirasi</th>
                        <td>: #{{ $aspirasi->id_aspirasi }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>: <span class="badge bg-info">{{ $aspirasi->kategori->ket_kategori }}</span></td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>: {{ $aspirasi->lokasi }}</td>
                    </tr>
                </table>

                <hr>

                <h6 class="fw-bold mb-3">Keterangan Aspirasi:</h6>
                <p class="text-justify">{{ $aspirasi->keterangan }}</p>
            </div>
        </div>

        <!-- Feedback -->
        @if($aspirasi->feedback)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-comment-dots me-2"></i>Feedback dari Admin</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $aspirasi->feedback }}</p>
                </div>
            </div>
        @endif

        <!-- Progres Perbaikan -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Progres Perbaikan</h5>
            </div>
            <div class="card-body">
                @if($aspirasi->progresPerbaikan->count() > 0)
                    <!-- Progress Bar -->
                    @php
                        $latestProgres = $aspirasi->progresPerbaikan->last();
                    @endphp
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Progress Keseluruhan</span>
                            <span class="fw-bold">{{ $latestProgres->persentase }}%</span>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated
                                        {{ $latestProgres->persentase == 100 ? 'bg-success' : 'bg-primary' }}"
                                 role="progressbar"
                                 style="width: {{ $latestProgres->persentase }}%"
                                 aria-valuenow="{{ $latestProgres->persentase }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                                {{ $latestProgres->persentase }}%
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Progres -->
                    <h6 class="fw-bold mb-3">Timeline Progres:</h6>
                    <div class="timeline">
                        @foreach($aspirasi->progresPerbaikan->sortByDesc('created_at') as $progres)
                            <div class="timeline-item mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="badge bg-primary">{{ $progres->persentase }}%</span>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $progres->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                        <p class="mb-0">{{ $progres->keterangan_progres }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-hourglass-half fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Belum ada progres perbaikan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Status Card -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Status Aspirasi</h6>
            </div>
            <div class="card-body text-center">
                @if($aspirasi->status == 'Menunggu')
                    <i class="fas fa-clock fa-4x text-warning mb-3"></i>
                    <h5 class="text-warning">Menunggu</h5>
                    <p class="text-muted">Aspirasi Anda sedang menunggu untuk ditinjau oleh admin</p>
                @elseif($aspirasi->status == 'Proses')
                    <i class="fas fa-spinner fa-4x text-primary mb-3"></i>
                    <h5 class="text-primary">Dalam Proses</h5>
                    <p class="text-muted">Aspirasi Anda sedang dalam proses penanganan</p>
                @else
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h5 class="text-success">Selesai</h5>
                    <p class="text-muted">Aspirasi Anda telah selesai ditangani</p>
                @endif
            </div>
        </div>

        <!-- Info -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Informasi</h6>
            </div>
            <div class="card-body">
                <ul class="mb-0 small">
                    <li class="mb-2">Anda dapat memantau status aspirasi secara real-time</li>
                    <li class="mb-2">Admin akan memberikan feedback dan update progres</li>
                    <li class="mb-2">Anda akan menerima notifikasi setiap ada perubahan status</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .timeline-item {
        position: relative;
        padding-left: 30px;
    }

    .timeline-item:before {
        content: '';
        position: absolute;
        left: 8px;
        top: 0;
        bottom: -20px;
        width: 2px;
        background: #e3e6f0;
    }

    .timeline-item:after {
        content: '';
        position: absolute;
        left: 4px;
        top: 10px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--primary-color);
    }

    .timeline-item:last-child:before {
        display: none;
    }
</style>
@endpush
@endsection
