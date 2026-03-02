@extends('layouts.app')

@section('title', 'Kelola Kategori - SIAP')
@section('page-title', 'Kelola Kategori')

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
        <a class="nav-link" href="{{ route('admin.histori') }}">
            <i class="fas fa-history"></i> Histori
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.kategori') }}">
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
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus me-2"></i>Tambah Kategori Baru
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kategori</label>
                        <input type="text"
                               class="form-control @error('ket_kategori') is-invalid @enderror"
                               name="ket_kategori"
                               maxlength="30"
                               placeholder="Contoh: Fasilitas Kelas"
                               required>
                        @error('ket_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maksimal 30 karakter</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Simpan Kategori
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <i class="fas fa-info-circle me-2"></i>Informasi
            </div>
            <div class="card-body">
                <p class="small mb-0">
                    Kategori digunakan untuk mengklasifikasikan aspirasi siswa.
                    Pastikan nama kategori jelas dan mudah dipahami.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card compact-card">
            <div class="card-header">
                <i class="fas fa-list me-2"></i>Daftar Kategori ({{ $kategori->count() }} kategori)
            </div>
            <div class="card-body">
                @if($kategori->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="80">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Jumlah Aspirasi</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategori as $index => $kat)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $kat->ket_kategori }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $kat->aspirasi->count() }}</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $kat->id_kategori }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.kategori.destroy', $kat->id_kategori) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?\n\nPerhatian: Semua aspirasi dengan kategori ini juga akan terhapus!')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        {{ $kat->aspirasi->count() > 0 ? 'disabled' : '' }}>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal{{ $kat->id_kategori }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-edit me-2"></i>Edit Kategori
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('admin.kategori.update', $kat->id_kategori) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Nama Kategori</label>
                                                            <input type="text"
                                                                   class="form-control"
                                                                   name="ket_kategori"
                                                                   value="{{ $kat->ket_kategori }}"
                                                                   maxlength="30"
                                                                   required>
                                                            <small class="text-muted">Maksimal 30 karakter</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            <i class="fas fa-times me-2"></i>Batal
                                                        </button>
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada kategori</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
