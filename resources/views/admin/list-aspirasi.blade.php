@extends('layouts.app')

@section('title', 'List Aspirasi - SIAP')
@section('page-title', 'List Aspirasi')

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.aspirasi') }}">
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
<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-filter me-2"></i>Filter Aspirasi
    </div>
    <div class="card-body">
        <form action="{{ route('admin.aspirasi') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="{{ request('tanggal') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <input type="month" class="form-control" name="bulan" value="{{ request('bulan') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Siswa</label>
                    <select class="form-select" name="siswa">
                        <option value="">Semua Siswa</option>
                        @foreach($siswaList as $siswa)
                            <option value="{{ $siswa->id }}" {{ request('siswa') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->username }} ({{ $siswa->nis }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->ket_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="col-md-9 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.aspirasi') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Aspirasi List -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i>Daftar Aspirasi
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
                            <td>{{ $item->created_at->format('d/m/Y') }}</td>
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
                                <p class="text-muted">Tidak ada aspirasi ditemukan</p>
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
