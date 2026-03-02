@extends('layouts.app')

@section('title', 'Histori - SIAP')
@section('page-title', 'Histori Aspirasi')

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
        <a class="nav-link" href="{{ route('siswa.status') }}">
            <i class="fas fa-info-circle"></i> Status Penyelesaian
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('siswa.histori') }}">
            <i class="fas fa-history"></i> Histori
        </a>
    </li>
</ul>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-history me-2"></i>Histori Aspirasi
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
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasi as $index => $item)
                        <tr>
                            <td>{{ $aspirasi->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $item->created_at->format('d/m/Y') }}</strong><br>
                                <small class="text-muted">{{ $item->created_at->format('H:i') }} WIB</small>
                            </td>
                            <td><span class="badge bg-info">{{ $item->kategori->ket_kategori }}</span></td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ Str::limit($item->keterangan, 50) }}</td>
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
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-3">Belum ada histori aspirasi</p>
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
@endsection
