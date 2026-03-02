@extends('layouts.app')

@section('title', 'Buat Aspirasi - SIAP')
@section('page-title', 'Buat Aspirasi Baru')

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('siswa.aspirasi.create') }}">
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
</ul>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Form Pengajuan Aspirasi</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Sampaikan aspirasi Anda terkait sarana dan prasarana sekolah dengan jelas dan detail.
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('siswa.aspirasi.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="id_kategori" class="form-label fw-bold">
                            Kategori Aspirasi <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('id_kategori') is-invalid @enderror"
                                id="id_kategori"
                                name="id_kategori"
                                required>
                            <option value=""> Pilih Kategori </option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->ket_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Pilih kategori yang sesuai dengan aspirasi Anda</small>
                    </div>

                    <div class="mb-4">
                        <label for="lokasi" class="form-label fw-bold">
                            Lokasi <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('lokasi') is-invalid @enderror"
                               id="lokasi"
                               name="lokasi"
                               value="{{ old('lokasi') }}"
                               placeholder="Contoh: Ruang Kelas XII IPA 1"
                               maxlength="50"
                               required>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Sebutkan lokasi spesifik dari sarana/prasarana yang dimaksud</small>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-bold">
                            Keterangan/Detail Aspirasi <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                  id="keterangan"
                                  name="keterangan"
                                  rows="6"
                                  placeholder="Jelaskan dengan detail kondisi atau masalah yang ingin Anda sampaikan..."
                                  required>{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Jelaskan kondisi atau masalah dengan detail agar dapat ditindaklanjuti dengan baik</small>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Aspirasi
                        </button>
                        <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tips -->
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Tips Mengajukan Aspirasi</h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Pilih kategori yang sesuai dengan aspirasi Anda</li>
                    <li>Sebutkan lokasi dengan jelas dan spesifik</li>
                    <li>Jelaskan kondisi atau masalah dengan detail</li>
                    <li>Gunakan bahasa yang sopan dan mudah dipahami</li>
                    <li>Pastikan informasi yang Anda berikan akurat</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
