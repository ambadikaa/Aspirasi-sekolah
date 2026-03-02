<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAP</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Dark Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/dark-theme.css') }}">

    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #0d1117 0%, #1e293b 100%);
            position: relative;
            overflow: hidden;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
            animation: pulse 4s infinite;
        }

        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }

        .school-icon {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            backdrop-filter: blur(10px);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .login-body {
            padding: 2.5rem;
        }

        .form-floating>.form-control {
            background: var(--bg-tertiary);
            border: 2px solid var(--border-color);
            color: var(--text-primary);
        }

        .form-floating>.form-control:focus {
            background: var(--bg-secondary);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }

        .form-floating>label {
            color: var(--text-muted);
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 1rem;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 0.75rem;
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.5);
        }

        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(59, 130, 246, 0.5);
            border-radius: 50%;
            animation: float-particle 15s infinite;
        }

        @keyframes float-particle {

            0%,
            100% {
                transform: translate(0, 0);
                opacity: 0;
            }

            10%,
            90% {
                opacity: 1;
            }

            50% {
                transform: translate(100px, -100px);
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Particles Background -->
        <div class="particles">
            @for ($i = 0; $i < 20; $i++)
                <div class="particle"
                    style="left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; animation-delay: {{ rand(0, 15) }}s;">
                </div>
            @endfor
        </div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="login-card animate-fadeIn">
                        <!-- Header -->
                        <div class="login-header">
                            <div class="school-icon">
                                <i class="fas fa-school text-white" style="font-size: 3rem;"></i>
                            </div>
                            <h2 class="text-white fw-bold mb-2">SIAP</h2>
                            <p class="text-white mb-0" style="opacity: 0.9;">Sistem Aspirasi Pengaduan</p>
                        </div>

                        <!-- Body -->
                        <div class="login-body">
                            @if ($errors->has('username'))
                                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>Login Gagal!</strong> {{ $errors->first('username') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.post') }}">
                                @csrf

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('username') is-invalid @enderror"
                                        id="username" name="username" placeholder="Username"
                                        value="{{ old('username') }}" required autofocus>
                                    <label for="username">
                                        <i class="fas fa-user me-2"></i>Username
                                    </label>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- ====== WRAPPER DITAMBAH (TAMBAHAN) ====== -->
                                <div class="mb-4 position-relative"> <!-- TAMBAHAN -->

                                    <div class="form-floating">
                                        <input type="password"
                                            class="form-control @error('password') is-invalid @enderror" id="password"
                                            name="password" placeholder="Password" required>
                                        <label for="password">
                                            <i class="fas fa-lock me-2"></i>Password
                                        </label>
                                    </div>

                                    <!-- ====== ICON MATA (TAMBAHAN) ====== -->
                                    <span id="togglePassword"
                                        style="position:absolute;
                                     right:15px;
                                     top:50%;
                                     transform:translateY(-50%);
                                     cursor:pointer;
                                     color:#6c757d;">
                                        <!-- TAMBAHAN -->
                                        <i class="fas fa-eye"></i>
                                    </span>

                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                </div>
                                <!-- ====== END WRAPPER ====== -->

                                <button type="submit" class="btn btn-login btn-primary w-100 mb-4">
                                    <i class="fas fa-sign-in-alt me-2"></i>LOGIN
                                </button>
                            </form>

                            <div class="text-center">
                                <a href="{{ route('landing') }}" class="text-decoration-none"
                                    style="color: var(--accent-primary);">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
                                </a>
                            </div>

                            <!-- Credentials Info -->
                            <div class="mt-4 p-3"
                                style="background: var(--bg-tertiary); border-radius: 0.75rem; border: 1px solid var(--border-color);">
                                <small class="text-muted d-block mb-2 fw-bold">
                                    <i class="fas fa-info-circle me-2"></i>Demo Credentials:
                                    <strong>dika anjay mabar</strong>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-4">
                        <small class="text-white-50">
                            &copy; {{ date('Y') }} SIAP - Sistem Aspirasi Pengaduan Sekolah
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
document.addEventListener("DOMContentLoaded", function () {

    const togglePassword = document.getElementById("togglePassword");
    const password = document.getElementById("password");

    if (togglePassword && password) {
        togglePassword.addEventListener("click", function () {

            const type = password.type === "password" ? "text" : "password";
            password.type = type;

            this.innerHTML = type === "password"
                ? '<i class="fas fa-eye"></i>'
                : '<i class="fas fa-eye-slash"></i>';
        });
    }

});
</script>
</body>
</body>

</html>
