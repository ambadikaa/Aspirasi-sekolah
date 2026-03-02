@extends('layouts.app')

@section('title', 'Edit Siswa - SIAP')
@section('page-title', 'Edit Siswa')

@section('content')

<div class="card">
    <div class="card-header"
        style="background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); border:none;">
        <h5 class="mb-0 text-white">
            <i class="fas fa-user-edit me-2"></i>Edit Data Siswa
        </h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username', $siswa->username) }}"
                        required>

                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">NIS</label>
                    <input type="text"
                        name="nis"
                        class="form-control @error('nis') is-invalid @enderror"
                        value="{{ old('nis', $siswa->nis) }}"
                        required>

                    @error('nis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Kelas</label>
                <input type="text"
                    name="kelas"
                    class="form-control @error('kelas') is-invalid @enderror"
                    value="{{ old('kelas', $siswa->kelas) }}"
                    required>

                @error('kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.siswa') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
