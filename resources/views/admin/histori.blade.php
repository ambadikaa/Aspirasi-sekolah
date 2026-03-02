@extends('layouts.app')

@section('title', 'Histori - SIAP')
@section('page-title', 'Histori Aspirasi')

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.aspirasi') }}">
            <i class="fas fa-list"></i> List Aspirasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.histori') }}">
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
<div class="card">
    <div class="card-header">
        <i class="fas fa-history me-2"></i>Histori Semua Aspirasi
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Siswa</th>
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
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $item->user->username }}</strong><br>
                                <small class="text-muted">{{ $item->user->nis }} - {{ $item->user->kelas }}</small>
                            </td>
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
                                <a href="{{ route('admin.aspirasi.detail', $item->id_aspirasi) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada histori</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $aspirasi->links() }}
        </div>
    </div>
</div>
@endsection
