
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Universitas Prabumulih</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(
                    135deg,
                    rgba(12, 27, 65, .86),
                    rgba(25, 48, 105, .78),
                    rgba(30, 58, 125, .84)
                ),
                url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-page::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: rgba(93, 139, 255, .13);
            filter: blur(100px);
            top: -180px;
            left: -120px;
            pointer-events: none;
        }

        .login-page::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(75, 111, 220, .15);
            filter: blur(100px);
            bottom: -180px;
            right: -100px;
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 440px;
        }

        .login-card {
            background: rgba(255, 255, 255, .98);
            border-radius: 25px;
            padding: 38px 40px 30px;
            box-shadow: 0 25px 70px rgba(5, 15, 42, .35);
            border: 1px solid rgba(255, 255, 255, .8);
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 13px;
            border-radius: 18px;
            color: white;
            background: linear-gradient(135deg, #142653, #315dc0);
            box-shadow: 0 8px 20px rgba(37, 76, 160, .25);
        }

        .brand h1 {
            margin: 0;
            color: #172b59;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .brand p {
            margin: 5px 0 0;
            color: #6480b7;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .brand-line {
            width: 45px;
            height: 3px;
            border-radius: 10px;
            margin: 17px auto 0;
            background: linear-gradient(90deg, #1c3474, #5285e8);
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin: 0 0 8px;
            color: #17264b;
            font-size: 25px;
            font-weight: 800;
        }

        .welcome p {
            margin: 0;
            color: #7a8498;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-label {
            display: block;
            color: #283858;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6682b8;
            display: flex;
            pointer-events: none;
        }

        .form-input {
            display: block;
            width: 100%;
            height: 49px;
            padding: 0 14px 0 44px;
            border: 1px solid #e0e6f0;
            border-radius: 11px;
            background: #f8faff;
            color: #24365d;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #4774cb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(71, 116, 203, .10);
        }

        .form-input::placeholder {
            color: #a5afc1;
        }

        .forgot {
            display: block;
            text-align: right;
            margin-top: 8px;
            color: #3864b5;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot:hover,
        .register-link:hover,
        .back-link:hover {
            color: #142653;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 2px 0 22px;
            color: #69758c;
            font-size: 12px;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: #244a9c;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(110deg, #142653, #244b9b, #3971d0);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(35, 73, 151, .20);
            transition: .25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 22px rgba(35, 73, 151, .28);
        }

        .register {
            text-align: center;
            margin-top: 23px;
            color: #8992a4;
            font-size: 12px;
        }

        .register-link {
            color: #315eaf;
            font-weight: 700;
            text-decoration: none;
            margin-left: 3px;
        }

        .card-footer {
            border-top: 1px solid #edf0f5;
            margin-top: 24px;
            padding-top: 18px;
            text-align: center;
        }

        .back-link {
            color: #7c879a;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .copyright {
            margin: 15px 0 0;
            color: #a6afbf;
            font-size: 10px;
        }

        .error-message {
            color: #dc2626;
            font-size: 11px;
            margin-top: 6px;
        }

        .session-message {
            padding: 11px 13px;
            margin-bottom: 18px;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
        }

        @media (max-width: 520px) {
            .login-page {
                padding: 25px 18px;
                background-attachment: scroll;
            }

            .login-card {
                padding: 30px 24px 25px;
                border-radius: 21px;
            }

            .welcome h2 {
                font-size: 23px;
            }
        }

        @media (max-width: 360px) {
            .login-card {
                padding: 26px 19px 22px;
            }

            .brand h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <main class="login-page">

        <div class="login-wrapper">

            <section class="login-card">

                <!-- Identitas Perpustakaan -->
                <div class="brand">
                    <div class="brand-icon">
                        <svg width="31" height="31" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                        </svg>
                    </div>

                    <h1>LIBRARY</h1>
                    <p>UNIVERSITAS PRABUMULIH</p>
                    <div class="brand-line"></div>
                </div>

                <!-- Sambutan -->
                <div class="welcome">
                    <h2>Selamat Datang!</h2>
                    <p>Silakan masuk menggunakan akun Anda untuk menikmati layanan perpustakaan digital Universitas Prabumulih.</p>
                </div>

                <!-- Pesan Status -->
                @if (session('status'))
                    <div class="session-message">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Alamat Email</label>

                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </span>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-input"
                                placeholder="Masukkan alamat email"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>

                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi</label>

                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 018 0v3"/>
                                </svg>
                            </span>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-input"
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password"
                            >
                        </div>

                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot">Lupa kata sandi?</a>
                        @endif
                    </div>

                    <label for="remember_me" class="remember">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="login-button">
                        Masuk ke Akun &nbsp; →
                    </button>
                </form>

                <!-- Registrasi -->
                <div class="register">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}" class="register-link">Daftar sekarang</a>
                </div>

                <!-- Footer -->
                <div class="card-footer">
                    <a href="/" class="back-link">← Kembali ke halaman utama</a>
                    <p class="copyright">© {{ date('Y') }} Universitas Prabumulih</p>
                </div>

            </section>

        </div>

    </main>

</body>
</html>
