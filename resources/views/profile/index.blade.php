@extends('layouts.app')

@section('title', 'Profil Saya - SIAP')
@section('page-title', 'Profil Saya')

@section('sidebar')
@if(Auth::user()->isAdmin())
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
        <a class="nav-link active" href="{{ route('profile.index') }}">
            <i class="fas fa-user"></i> Profil
        </a>
    </li>
</ul>
@else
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
        <a class="nav-link" href="{{ route('siswa.histori') }}">
            <i class="fas fa-history"></i> Histori
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('profile.index') }}">
            <i class="fas fa-user"></i> Profil
        </a>
    </li>
</ul>
@endif
@endsection

@section('content')
<div class="row">
    <!-- Profile Photo Card -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-camera me-2"></i>Foto Profil</h5>
            </div>
            <div class="card-body text-center">
                <!-- Photo Preview -->
                <div class="mb-4">
                    <img src="{{ $user->profilePhoto() }}"
                         alt="{{ $user->username }}"
                         class="rounded-circle"
                         style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #f8f9fc;"
                         id="photoPreview">
                </div>

                <!-- Upload Form -->
                <form action="{{ route('profile.update.photo') }}" method="POST" enctype="multipart/form-data" id="uploadPhotoForm">
                    @csrf
                    <div class="mb-3">
                        <input type="file"
                               class="form-control @error('profile_photo') is-invalid @enderror"
                               name="profile_photo"
                               id="profile_photo"
                               accept="image/*"
                               onchange="previewPhoto(this)">
                        @error('profile_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: JPG, PNG, GIF. Max: 2MB</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-upload me-2"></i>Upload Foto
                    </button>
                </form>

                @if($user->profile_photo)
                <form action="{{ route('profile.remove.photo') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto profil?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="fas fa-trash me-2"></i>Hapus Foto
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Profile Information -->
    <div class="col-lg-8">
        <!-- User Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Informasi Profil</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text"
                               class="form-control @error('username') is-invalid @enderror"
                               name="username"
                               value="{{ old('username', $user->username) }}"
                               required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Role</label>
                        <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly>
                    </div>

                    @if($user->isSiswa())
                    <div class="mb-3">
                        <label class="form-label fw-bold">NIS</label>
                        <input type="text"
                               class="form-control @error('nis') is-invalid @enderror"
                               name="nis"
                               value="{{ old('nis', $user->nis) }}"
                               required>
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kelas</label>
                        <input type="text"
                               class="form-control @error('kelas') is-invalid @enderror"
                               name="kelas"
                               value="{{ old('kelas', $user->kelas) }}"
                               required>
                        @error('kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Ubah Password</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password Lama</label>
                        <input type="password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               name="current_password"
                               required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password Baru</label>
                        <input type="password"
                               class="form-control @error('new_password') is-invalid @enderror"
                               name="new_password"
                               required>
                        @error('new_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Konfirmasi Password Baru</label>
                        <input type="password"
                               class="form-control"
                               name="new_password_confirmation"
                               required>
                    </div>

                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-key me-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            document.getElementById('photoPreview').src = e.target.result;
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
