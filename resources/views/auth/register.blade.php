
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi - KoperasiKu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f4f7fb;
            color: #243247;
        }

        .register-card {
            width: 100%;
            max-width: 460px;
            padding: 35px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(36, 50, 71, 0.08);
        }

        .register-title {
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 8px;
        }

        .register-description {
            text-align: center;
            color: #778196;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 8px;
        }

        .btn-register {
            width: 100%;
            padding: 11px;
            border-radius: 8px;
            background-color: #243247;
            color: white;
            font-weight: 600;
            border: none;
        }

        .btn-register:hover {
            background-color: #354966;
            color: white;
        }

        .login-link {
            color: #243247;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container px-3">
        <div class="register-card mx-auto">

            <div class="register-title">KoperasiKu</div>

            <p class="register-description">
                Silakan buat akun untuk bergabung bersama kami
            </p>

            {{-- Menampilkan pesan kesalahan --}}
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Registrasi gagal!</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        id="name"
                        class="form-control"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autofocus
                        autocomplete="name"
                    >
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        id="email"
                        class="form-control"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        autocomplete="username"
                    >
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        id="password"
                        class="form-control"
                        type="password"
                        name="password"
                        placeholder="Buat password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>

                    <input
                        id="password_confirmation"
                        class="form-control"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                {{-- Tombol Registrasi --}}
                <button type="submit" class="btn btn-register">
                    Daftar Sekarang
                </button>

                {{-- Link Login --}}
                <div class="text-center mt-4">
                    <span class="small text-muted">
                        Sudah memiliki akun?
                    </span>

                    <a href="{{ route('login') }}" class="login-link">
                        Login di sini
                    </a>
                </div>

            </form>

        </div>
    </div>

</body>
</html>
