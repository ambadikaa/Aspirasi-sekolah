@extends('layouts.app')

@section('title', 'Status Penyelesaian - SIAP')
@section('page-title', 'Status Penyelesaian')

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
        <a class="nav-link" href="{{ route('siswa.aspirasi') }}">
            <i class="fas fa-list"></i> Aspirasi Saya
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('siswa.status') }}">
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
<div class="row mb-4">
    <!-- Status Filter Cards -->
    <div class="col-md-4 mb-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-3x text-warning mb-2"></i>
                <h5 class="text-warning">Menunggu</h5>
                <p class="mb-0">Aspirasi dalam antrian</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <i class="fas fa-spinner fa-3x text-primary mb-2"></i>
                <h5 class="text-primary">Proses</h5>
                <p class="mb-0">Sedang ditangani</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                <h5 class="text-success">Selesai</h5>
                <p class="mb-0">Telah ditangani</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-info-circle me-2"></i>Status Penyelesaian Aspirasi
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasi as $index => $item)
                        @php
                            $latestProgres = $item->progresPerbaikan->last();
                            $persentase = $latestProgres ? $latestProgres->persentase : 0;
                        @endphp
                        <tr>
                            <td>{{ $aspirasi->firstItem() + $index }}</td>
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
                                <div class="progress" style="height: 20px; min-width: 100px;">
                                    <div class="progress-bar {{ $persentase == 100 ? 'bg-success' : 'bg-primary' }}"
                                         role="progressbar"
                                         style="width: {{ $persentase }}%"
                                         aria-valuenow="{{ $persentase }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                        {{ $persentase }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('siswa.aspirasi.detail', $item->id_aspirasi) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-3">Belum ada aspirasi</p>
                                <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Buat Aspirasi Baru
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($aspirasi->count() > 0)
            <div class="mt-3">
                {{ $aspirasi->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Info Card -->
<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Informasi Status</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <h6 class="text-warning"><i class="fas fa-clock me-2"></i>Menunggu</h6>
                <p class="small">Aspirasi Anda sedang menunggu untuk ditinjau dan diproses oleh admin.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-primary"><i class="fas fa-spinner me-2"></i>Proses</h6>
                <p class="small">Aspirasi Anda sedang dalam proses penanganan. Anda dapat memantau progres perbaikan secara real-time.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-success"><i class="fas fa-check-circle me-2"></i>Selesai</h6>
                <p class="small">Aspirasi Anda telah selesai ditangani. Terima kasih atas partisipasinya!</p>
            </div>
        </div>
    </div>
</div>
@endsection
