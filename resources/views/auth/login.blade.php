<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Wrapstation</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-image: url('{{ asset('images/background/wrapstation.JPG') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .login-card {
            width: 420px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
        }

        /* Petunjuk Login */
        .login-info {
            text-align: center;
            margin-top: 18px;
            padding: 12px;
            background-color: #f1f1f1;
            border-radius: 8px;
        }

        .login-info h6 {
            font-weight: bold;
            margin-bottom: 8px;
            color: #212529;
        }

        .login-info p {
            margin: 4px 0;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>

<body>

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow-sm border-0 p-4 login-card">

            <div class="text-center mb-4">
                <h3 class="fw-bold">WRAPSTATION</h3>
                <p class="text-muted mb-0">Login Administrator</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    Periksa kembali email dan password.
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="Masukkan email" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                        required>
                </div>

                <button type="submit" class="btn btn-dark w-100">
                    Login
                </button>
            </form>

            <!-- Petunjuk Login Admin -->
            <div class="login-info">
                <h6>Petunjuk Login</h6>
                <p>Email: dhikangrh9@gmail.com</p>
                <p>Password: password</p>
            </div>

            <div class="text-center mt-4">
                <a href="/" class="text-decoration-none text-muted">
                    Kembali ke halaman utama
                </a>
            </div>

        </div>

    </div>

</body>

</html>
