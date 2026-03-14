<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Gudang</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #4c9bff, #a4d4ff);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.20);
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
        }

        .login-card img {
            max-height: 120px;
            margin-bottom: 15px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-login {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }

        .brand-title {
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .subtitle {
            font-size: 0.95rem;
            opacity: 0.85;
        }

        @media (max-width: 576px) {
            body {
                padding: 20px;
            }

            .login-card {
                max-width: 100%;
                padding: 25px;
                border-radius: 16px;
            }

            .login-card img {
                max-height: 100px;
            }

            .brand-title {
                font-size: 1.5rem;
            }

            .subtitle {
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>

    <div class="login-card text-center">

        <!-- Logo / Gambar -->
        <img src="{{ asset('images/admin.png') }}" alt="Login Illustration" class="img-fluid">

        <h3 class="brand-title text-primary">Sistem Gudang</h3>
        <p class="subtitle text-muted mb-4">
            Login dulu yaa biar bisa akses dashboard admin
        </p>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3 text-start">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="masukkan email admin" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="masukkan password..." required>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-login">
                Login Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                {{ date('Y') }} Sistem Gudang | Admin Access Only
            </small>
        </div>
    </div>


    <!-- POPUP jika login gagal -->
    @if (session('error'))
        <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
                    <div class="modal-header bg-primary text-white" style="border-radius: 18px 18px 0 0;">
                        <h5 class="modal-title fw-bold">Oops </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <h5 class="fw-bold text-danger">Login gagal!</h5>
                        <p class="mb-0">{{ session('error') }}</p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button class="btn btn-primary px-4" data-bs-dismiss="modal">Oke</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            errorModal.show();
        </script>
    @endif

</body>

</html>
