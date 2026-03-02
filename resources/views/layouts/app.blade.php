<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAP - Sistem Aspirasi Pengaduan')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- DARK THEME (WAJIB PALING BAWAH) -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body>
    <div class="d-flex">

        <!-- Sidebar -->
        <nav class="sidebar p-3">
            <div class="text-center mb-4">
                <h4 class="text-white fw-bold">SIAP</h4>
                <p class="text-white-50 small">Sistem Aspirasi Pengaduan</p>
            </div>

            @yield('sidebar')
        </nav>

        <!-- Main Content -->
        <div class="flex-grow-1">

            <!-- Topbar -->
            <nav class="topbar navbar navbar-expand mb-4 px-4 py-3">
                <div class="container-fluid">
                    <h5 class="mb-0">@yield('page-title')</h5>

                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center"
                               href="#"
                               id="profileDropdown"
                               role="button"
                               data-bs-toggle="dropdown">

                                <img src="{{ Auth::user()->profilePhoto() }}"
                                     alt="{{ Auth::user()->username }}"
                                     class="profile-photo-topbar me-2">

                                <div class="d-none d-md-block me-2">
                                    <div class="fw-bold">{{ Auth::user()->username }}</div>
                                    <small class="text-muted">{{ ucfirst(Auth::user()->role) }}</small>
                                </div>

                                <i class="fas fa-chevron-down text-muted"></i>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end profile-dropdown shadow">
                                <li class="dropdown-header text-center">
                                    <img src="{{ Auth::user()->profilePhoto() }}"
                                         alt="{{ Auth::user()->username }}"
                                         class="profile-photo-large mb-2">
                                    <div class="fw-bold">{{ Auth::user()->username }}</div>
                                    <small>
                                        {{ Auth::user()->role === 'admin' ? 'Administrator' : Auth::user()->nis }}
                                    </small>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                                        <i class="fas fa-user me-2"></i>Profil Saya
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.index') }}#change-password">
                                        <i class="fas fa-key me-2"></i>Ubah Password
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid px-4">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
