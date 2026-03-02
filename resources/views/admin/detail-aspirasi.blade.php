@extends('layouts.app')

@section('title', 'Detail Aspirasi - SIAP')
@section('page-title', 'Detail Aspirasi')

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
</ul>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.aspirasi') }}" class="btn btn-secondary">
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
                <table class="table table-borderless">
                    <tr>
                        <th width="200">ID Aspirasi</th>
                        <td>: #{{ $aspirasi->id_aspirasi }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pengajuan</th>
                        <td>: {{ $aspirasi->created_at->format('d F Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <th>Nama Siswa</th>
                        <td>: {{ $aspirasi->user->username }}</td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td>: {{ $aspirasi->user->nis }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>: {{ $aspirasi->user->kelas }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>: <span class="badge bg-info">{{ $aspirasi->kategori->ket_kategori }}</span></td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>: {{ $aspirasi->lokasi }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>:
                            @if($aspirasi->status == 'Menunggu')
                                <span class="badge badge-status bg-warning">Menunggu</span>
                            @elseif($aspirasi->status == 'Proses')
                                <span class="badge badge-status bg-primary">Proses</span>
                            @else
                                <span class="badge badge-status bg-success">Selesai</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <hr>

                <h6 class="fw-bold mb-3">Keterangan Aspirasi:</h6>
                <p class="text-justify">{{ $aspirasi->keterangan }}</p>
            </div>
        </div>

        <!-- Feedback -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-comment-dots me-2"></i>Feedback</h5>
            </div>
            <div class="card-body">
                @if($aspirasi->feedback)
                    <div class="alert alert-info">
                        <strong>Feedback Admin:</strong><br>
                        {{ $aspirasi->feedback }}
                    </div>
                @else
                    <p class="text-muted">Belum ada feedback</p>
                @endif

                <form action="{{ route('admin.aspirasi.feedback', $aspirasi->id_aspirasi) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Update Feedback</label>
                        <textarea class="form-control" name="feedback" rows="4" required>{{ $aspirasi->feedback }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Feedback
                    </button>
                </form>
            </div>
        </div>

        <!-- Progres Perbaikan -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Progres Perbaikan</h5>
            </div>
            <div class="card-body">
                @if($aspirasi->progresPerbaikan->count() > 0)
                    <div class="mb-4">
                        @foreach($aspirasi->progresPerbaikan as $progres)
                            <div class="mb-3 p-3 bg-light rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>{{ $progres->created_at->format('d/m/Y H:i') }}</strong>
                                    <span class="badge bg-primary">{{ $progres->persentase }}%</span>
                                </div>
                                <p class="mb-0">{{ $progres->keterangan_progres }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-3">Belum ada progres perbaikan</p>
                @endif

                <hr>

                <form action="{{ route('admin.aspirasi.progres', $aspirasi->id_aspirasi) }}" method="POST">
                    @csrf
                    <h6 class="fw-bold mb-3">Tambah Progres Baru</h6>
                    <div class="mb-3">
                        <label class="form-label">Keterangan Progres</label>
                        <textarea class="form-control" name="keterangan_progres" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Persentase (%)</label>
                        <input type="number" class="form-control" name="persentase" min="0" max="100" required>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Tambah Progres
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Kelola Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.aspirasi.status', $aspirasi->id_aspirasi) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Update Status</label>
                        <select class="form-select" name="status" required>
                            <option value="Menunggu" {{ $aspirasi->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Proses" {{ $aspirasi->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                            <option value="Selesai" {{ $aspirasi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sync-alt me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
