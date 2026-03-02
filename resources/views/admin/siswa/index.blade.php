@extends('layouts.app')

@section('title', 'Kelola Siswa - SIAP')
@section('page-title', 'Manajemen Siswa')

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
            <a class="nav-link" href="{{ route('admin.kategori') }}">
                <i class="fas fa-tags"></i> Kategori
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.siswa') }}">
                <i class="fas fa-users"></i> Kelola Siswa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('profile.index') }}">
                <i class="fas fa-user"></i> Profil
            </a>
        </li>
    </ul>
@endsection

@section('content')
    <!-- Header Card -->
    <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="text-white fw-bold mb-2">
                        <i class="fas fa-users me-2"></i>Manajemen Siswa
                    </h3>
                    <p class="text-white mb-0" style="opacity: 0.9;">
                        Kelola data siswa, tambah siswa baru, edit, atau hapus data siswa
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="text-white">
                        <h2 class="fw-bold mb-0">{{ $totalSiswa }}</h2>
                        <small style="opacity: 0.9;">Total Siswa</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#tambahSiswaModal">
                        <i class="fas fa-user-plus me-2"></i>Tambah Siswa Baru
                    </button>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('admin.siswa') }}" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search"
                                placeholder="Cari username, NIS, atau kelas..." value="{{ request('search') }}">
                            <button class="btn btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @if (request('search'))
                                <a href="{{ route('admin.siswa') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Siswa Table -->
    <div class="card">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
            <h5 class="mb-0 text-white">
                <i class="fas fa-list me-2"></i>Daftar Siswa
            </h5>
        </div>

        <div class="card-body">
            @if ($siswa->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 15%;">Foto</th>
                                <th style="width: 15%;">Username</th>
                                <th style="width: 12%;">NIS</th>
                                <th style="width: 15%;">Kelas</th>
                                <th style="width: 10%;">Aspirasi</th>
                                <th style="width: 13%;">Terdaftar</th>
                                <th style="width: 15%;" class="text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($siswa as $index => $s)
                                <tr>
                                    <td>{{ $siswa->firstItem() + $index }}</td>

                                    <td>
                                        <img src="{{ $s->profilePhoto() }}" class="rounded-circle"
                                            style="width:50px;height:50px;object-fit:cover;border:3px solid #667eea;">
                                    </td>

                                    <td>
                                        <div class="fw-bold text-white">{{ $s->username }}</div>
                                        <small class="text-muted">
                                            <i class="fas fa-circle fa-xs text-success me-1"></i>Aktif
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: rgba(102, 126, 234, 0.2); color: #a78bfa; border: 1px solid #a78bfa; padding: 0.5rem 0.75rem;">
                                            {{ $s->nis }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas fa-graduation-cap me-1" style="color: #667eea;"></i>
                                        {{ $s->kelas }}
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $s->aspirasi->count() }} Aspirasi
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-white-50">
                                            {{ $s->created_at->format('d M Y') }}
                                        </small>
                                    </td>

                                    <td class="text-center">
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#detailSiswaModal{{ $s->id }}">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $siswa->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x mb-3" style="color: var(--text-muted);"></i>
                    <h5 class="text-white mb-2">
                        @if(request('search'))
                            Tidak Ada Hasil
                        @else
                            Belum Ada Siswa
                        @endif
                    </h5>
                    <p class="text-muted mb-3">
                        @if(request('search'))
                            Tidak ada siswa yang sesuai dengan pencarian "{{ request('search') }}"
                        @else
                            Belum ada siswa terdaftar. Klik tombol dibawah untuk menambah siswa baru.
                        @endif
                    </p>
                    @if(request('search'))
                        <a href="{{ route('admin.siswa') }}" class="btn btn-outline-primary">
                            <i class="fas fa-times me-2"></i>Reset Pencarian
                        </a>
                    @else
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahSiswaModal">
                            <i class="fas fa-user-plus me-2"></i>Tambah Siswa Pertama
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Detail untuk setiap siswa -->
    @foreach ($siswa as $s)
        <div class="modal fade" id="detailSiswaModal{{ $s->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="background: var(--bg-card); border:1px solid var(--border-color);">
                    <div class="modal-header" style="background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); border:none;">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-user me-2"></i>Detail Siswa
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <img src="{{ $s->profilePhoto() }}" class="rounded-circle"
                                style="width:120px;height:120px;object-fit:cover;border:4px solid #667eea;">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small">USERNAME</label>
                                <div class="text-white fw-bold">{{ $s->username }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted small">NIS</label>
                                <div class="text-white fw-bold">{{ $s->nis }}</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">KELAS</label>
                            <div class="text-white fw-bold">{{ $s->kelas }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">TOTAL ASPIRASI</label>
                            <div class="text-white fw-bold">{{ $s->aspirasi->count() }} Aspirasi</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small">TERDAFTAR SEJAK</label>
                            <div class="text-white fw-bold">{{ $s->created_at->isoFormat('dddd, D MMMM Y') }}</div>
                        </div>

                        <hr style="border-color: var(--border-color);">

                        <div class="d-flex justify-content-between gap-2">
                            <button class="btn btn-warning flex-fill" data-bs-toggle="modal"
                                    data-bs-target="#editSiswaModal{{ $s->id }}" data-bs-dismiss="modal">
                                <i class="fas fa-edit me-2"></i>Edit
                            </button>

                            <button class="btn btn-info flex-fill" data-bs-toggle="modal"
                                    data-bs-target="#resetPasswordModal{{ $s->id }}" data-bs-dismiss="modal">
                                <i class="fas fa-key me-2"></i>Reset Password
                            </button>

                            <button class="btn btn-danger flex-fill" data-bs-toggle="modal"
                                    data-bs-target="#hapusSiswaModal{{ $s->id }}" data-bs-dismiss="modal">
                                <i class="fas fa-trash me-2"></i>Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editSiswaModal{{ $s->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="background: var(--bg-card); border: 1px solid var(--border-color);">
                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-user-edit me-2"></i>Edit Data Siswa
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.siswa.update', $s->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="text-center mb-4">
                                <img src="{{ $s->profilePhoto() }}" class="rounded-circle mb-2"
                                    style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #667eea;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-user me-2 text-primary"></i>Username
                                </label>
                                <input type="text" class="form-control" name="username" value="{{ $s->username }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-id-card me-2 text-success"></i>NIS
                                </label>
                                <input type="text" class="form-control" name="nis" value="{{ $s->nis }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-graduation-cap me-2 text-warning"></i>Kelas
                                </label>
                                <input type="text" class="form-control" name="kelas" value="{{ $s->kelas }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-lock me-2 text-danger"></i>Password Baru (Kosongkan jika tidak ingin ubah)
                                </label>
                                <input type="password" class="form-control" name="password" placeholder="Min. 6 karakter">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-color: var(--border-color);">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i>Batal
                            </button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Reset Password Modal -->
        <div class="modal fade" id="resetPasswordModal{{ $s->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="background: var(--bg-card); border: 1px solid var(--border-color);">
                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-key me-2"></i>Reset Password
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.siswa.reset-password', $s->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Reset password untuk: <strong>{{ $s->username }}</strong> ({{ $s->nis }})
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-lock me-2 text-danger"></i>Password Baru
                                </label>
                                <input type="password" class="form-control" name="new_password" placeholder="Min. 6 karakter" required>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-color: var(--border-color);">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i>Batal
                            </button>
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-key me-2"></i>Reset Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hapus Modal -->
        <div class="modal fade" id="hapusSiswaModal{{ $s->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="background: var(--bg-card); border: 1px solid var(--border-color);">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.siswa.destroy', $s->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <i class="fas fa-trash-alt fa-4x text-danger mb-3"></i>
                                <h5 class="text-white">Yakin ingin menghapus siswa ini?</h5>
                            </div>
                            <div class="alert alert-danger">
                                <strong>Username:</strong> {{ $s->username }}<br>
                                <strong>NIS:</strong> {{ $s->nis }}<br>
                                <strong>Kelas:</strong> {{ $s->kelas }}<br>
                                <strong>Total Aspirasi:</strong> {{ $s->aspirasi->count() }}
                            </div>
                            <p class="text-muted mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                @if($s->aspirasi->count() > 0)
                                <strong class="text-warning">Perhatian!</strong> Siswa ini memiliki {{ $s->aspirasi->count() }} aspirasi. Data akan ikut terhapus!
                                @else
                                Data yang dihapus tidak dapat dikembalikan!
                                @endif
                            </p>
                        </div>
                        <div class="modal-footer" style="border-color: var(--border-color);">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i>Batal
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Ya, Hapus!
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Modal Tambah Siswa -->
    <div class="modal fade" id="tambahSiswaModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background: var(--bg-card); border: 1px solid var(--border-color);">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-user-plus me-2"></i>Tambah Siswa Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.siswa.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-user me-2 text-primary"></i>Username <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                       name="username" placeholder="Contoh: johndoe" value="{{ old('username') }}">
                                @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Username harus unique</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-lock me-2 text-danger"></i>Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       name="password" placeholder="Min. 6 karakter">
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Minimal 6 karakter</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-id-card me-2 text-success"></i>NIS <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('nis') is-invalid @enderror"
                                       name="nis" placeholder="Contoh: 2024001" value="{{ old('nis') }}" maxlength="10">
                                @error('nis')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">NIS harus unique, max 10 karakter</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-graduation-cap me-2 text-warning"></i>Kelas <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('kelas') is-invalid @enderror"
                                       name="kelas" placeholder="Contoh: XII IPA 1" value="{{ old('kelas') }}" maxlength="10">
                                @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Max 10 karakter</small>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Catatan:</strong> Role akan otomatis diset sebagai <strong>"siswa"</strong>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-color: var(--border-color);">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>Simpan Siswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
