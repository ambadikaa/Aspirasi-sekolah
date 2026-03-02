@extends('layouts.app')

@section('title', 'Aspirasi Saya - SIAP')
@section('page-title', 'Aspirasi Saya')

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
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-list me-2"></i>Daftar Aspirasi Saya
        </div>
        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-2"></i>Buat Aspirasi Baru
        </a>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasi as $index => $item)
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
                                <a href="{{ route('siswa.aspirasi.detail', $item->id_aspirasi) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-3">Belum ada aspirasi</p>
                                <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Buat Aspirasi Pertama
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
@endsection
