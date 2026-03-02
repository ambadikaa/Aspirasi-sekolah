@extends('layouts.app')

@section('title', 'Reset Password - SIAP')
@section('page-title', 'Reset Password')

@section('content')

<div class="card">
    <div class="card-header"
        style="background: linear-gradient(135deg,#ff512f 0%,#dd2476 100%); border:none;">
        <h5 class="mb-0 text-white">
            <i class="fas fa-key me-2"></i>Reset Password Siswa
        </h5>
    </div>

    <div class="card-body">

        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Anda akan mengganti password untuk siswa:
            <strong>{{ $siswa->username }}</strong>
        </div>

        <form action="{{ route('admin.siswa.updatePassword', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Password Baru</label>
                <input type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required>

                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">Minimal 6 karakter</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Konfirmasi Password</label>
                <input type="password"
                    name="password_confirmation"
                    class="form-control"
                    required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.siswa') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-sync me-2"></i>Reset Password
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
