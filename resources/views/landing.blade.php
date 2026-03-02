<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAP - Sistem Aspirasi Pengaduan Sekolah</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Dark Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/dark-theme.css') }}">

    <style>
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #0d1117 0%, #1e293b 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
            animation: pulse 4s infinite;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            border-color: var(--accent-primary);
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
        }

        .feature-card:hover .icon-box {
            transform: rotate(10deg) scale(1.1);
        }

        .btn-hero {
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <div class="mb-4">
                        <span class="badge bg-primary mb-3" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                            <i class="fas fa-star me-2"></i>Platform Aspirasi Sekolah SMK-AL AZHAR
                        </span>
                    </div>

                    <h1 class="display-3 fw-bold text-white mb-4">
                        Sistem Aspirasi Pengaduan
                        <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            Sekolah
                        </span>
                    </h1>

                    <p class="lead text-white-50 mb-5" style="font-size: 1.25rem;">
                        Platform sekolah untuk menyampaikan aspirasi dan pengaduan fasilitas sekolah.
                        Mudah, cepat, dan transparan.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-hero">
                            <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                        </a>
                        <a href="#features" class="btn btn-outline-primary btn-hero">
                            <i class="fas fa-info-circle me-2"></i>Pelajari Lebih Lanjut
                        </a>
                    </div>

                    <div class="mt-5 d-flex gap-4 text-white-50">
                        <div>
                            <h3 class="text-white fw-bold mb-0">100+</h3>
                            <small>Aspirasi Diproses</small>
                        </div>
                        <div>
                            <h3 class="text-white fw-bold mb-0">95%</h3>
                            <small>Tingkat Kepuasan</small>
                        </div>
                        <div>
                            <h3 class="text-white fw-bold mb-0">24/7</h3>
                            <small>Akses Kapan Saja</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 d-none d-lg-block">
                    <div class="text-center float-animation">
                        <i class="fas fa-school" style="font-size: 20rem; color: rgba(59, 130, 246, 0.2);"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5" style="background: var(--bg-primary);">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-white mb-3">Fitur Unggulan</h2>
                <p class="lead text-white-50">Kenapa harus menggunakan SIAP?</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-bolt text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-3">Cepat & Mudah</h4>
                        <p class="text-white-50 mb-0">
                            Ajukan aspirasi hanya dalam hitungan detik. Interface yang intuitif dan user-friendly.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-shield-alt text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-3">Aman & Terpercaya</h4>
                        <p class="text-white-50 mb-0">
                            Data Anda aman dengan enkripsi tingkat tinggi. Privasi terjaga dengan baik.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-chart-line text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-3">Tracking Real-time</h4>
                        <p class="text-white-50 mb-0">
                            Pantau progress aspirasi Anda secara real-time dengan notifikasi update.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-users text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-3">Multi Role</h4>
                        <p class="text-white-50 mb-0">
                            Sistem mendukung multiple user role: Admin dan Siswa dengan akses berbeda.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-mobile-alt text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-3">Responsive Design</h4>
                        <p class="text-white-50 mb-0">
                            Akses dari perangkat apapun. Desktop, tablet, atau smartphone - semua support!
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-history text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-3">Riwayat Lengkap</h4>
                        <p class="text-white-50 mb-0">
                            Lihat seluruh histori aspirasi Anda dengan sistem arsip yang terorganisir.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-5" style="background: var(--bg-secondary);">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-white mb-3">Cara Kerja</h2>
                <p class="lead text-white-50">Proses yang simple dan efektif</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="mb-4">
                        <div class="mx-auto" style="width: 100px; height: 100px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: bold; color: white; box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);">
                            1
                        </div>
                    </div>
                    <h5 class="text-white fw-bold mb-3">Login</h5>
                    <p class="text-white-50">Masuk menggunakan akun Anda (Admin atau Siswa)</p>
                </div>

                <div class="col-lg-3 col-md-6 text-center">
                    <div class="mb-4">
                        <div class="mx-auto" style="width: 100px; height: 100px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: bold; color: white; box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);">
                            2
                        </div>
                    </div>
                    <h5 class="text-white fw-bold mb-3">Ajukan Aspirasi</h5>
                    <p class="text-white-50">Isi form dengan detail keluhan atau saran Anda</p>
                </div>

                <div class="col-lg-3 col-md-6 text-center">
                    <div class="mb-4">
                        <div class="mx-auto" style="width: 100px; height: 100px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: bold; color: white; box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);">
                            3
                        </div>
                    </div>
                    <h5 class="text-white fw-bold mb-3">Admin Review</h5>
                    <p class="text-white-50">Admin akan review dan mulai proses penanganan</p>
                </div>

                <div class="col-lg-3 col-md-6 text-center">
                    <div class="mb-4">
                        <div class="mx-auto" style="width: 100px; height: 100px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: bold; color: white; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                            4
                        </div>
                    </div>
                    <h5 class="text-white fw-bold mb-3">Selesai</h5>
                    <p class="text-white-50">Dapatkan notifikasi saat aspirasi selesai diproses</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container py-5">
            <div class="text-center">
                <h2 class="display-5 fw-bold text-white mb-3">Siap Menyampaikan Aspirasi?</h2>
                <p class="lead text-white mb-4" style="opacity: 0.9;">
                    Bergabunglah dengan ratusan siswa yang sudah menggunakan SIAP
                </p>
                <a href="{{ route('login') }}" class="btn btn-light btn-lg px-5 py-3" style="font-weight: 600; border-radius: 0.75rem;">
                    <i class="fas fa-rocket me-2"></i>Mulai Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4" style="background: var(--bg-primary); border-top: 1px solid var(--border-color);">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-white fw-bold mb-3">
                        <i class="fas fa-school me-2"></i>SIAP
                    </h5>
                    <p class="text-white-50">
                        Sistem Aspirasi Pengaduan Sekolah - Platform modern untuk meningkatkan kualitas fasilitas sekolah.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Login</a></li>
                        <li class="mb-2"><a href="#features" class="text-white-50 text-decoration-none">Fitur</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Bantuan</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i>guasigma53@gmai.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>0838-7797-7838</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>wonoasih</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: var(--border-color); margin: 2rem 0;">
            <div class="text-center text-white-50">
                <small>&copy; {{ date('Y') }} SIAP. All rights reserved. Made with dika mode gila<i class=></i></small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>
