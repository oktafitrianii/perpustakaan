
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#071a3b">
    <title>Login - Perpustakaan Digital Universitas Prabumulih</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #071a3b;
            --navy-dark: #04132e;
            --navy-light: #102e64;
            --blue: #2864ad;
            --gold: #e3bd68;
            --gold-light: #f6dfa2;
            --white: #ffffff;
            --muted: #aebdd4;
            --danger: #ffaaaa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--navy-dark);
        }

        .login-page {
            min-height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 20px;
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(
                    115deg,
                    rgba(4, 17, 42, .94) 0%,
                    rgba(7, 29, 70, .88) 50%,
                    rgba(15, 48, 99, .76) 100%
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
            width: 550px;
            height: 550px;
            top: -230px;
            left: -180px;
            border-radius: 50%;
            border: 1px solid rgba(227, 189, 104, .15);
            box-shadow:
                0 0 0 35px rgba(227, 189, 104, .025),
                0 0 0 75px rgba(227, 189, 104, .02);
            pointer-events: none;
        }

        .login-page::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            bottom: -260px;
            right: -150px;
            border-radius: 50%;
            border: 1px solid rgba(227, 189, 104, .18);
            box-shadow:
                0 0 0 35px rgba(227, 189, 104, .025),
                0 0 0 75px rgba(227, 189, 104, .02);
            pointer-events: none;
        }

        .login-wrapper {
            width: 100%;
            max-width: 465px;
            position: relative;
            z-index: 2;
        }

        /* LOGIN CARD */
        .login-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                150deg,
                rgba(13, 39, 83, .98),
                rgba(5, 23, 53, .99)
            );
            border: 1px solid rgba(227, 189, 104, .45);
            border-radius: 24px;
            padding: 37px 39px 27px;
            box-shadow:
                0 30px 80px rgba(0, 0, 0, .42),
                inset 0 1px 0 rgba(255, 255, 255, .08);
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 2px;
            background: linear-gradient(
                90deg,
                transparent,
                var(--gold),
                transparent
            );
        }

        /* BRAND */
        .brand {
            text-align: center;
            margin-bottom: 31px;
        }

        .brand-icon {
            width: 69px;
            height: 69px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border-radius: 20px;
            color: var(--navy);
            background: linear-gradient(
                135deg,
                var(--gold),
                var(--gold-light)
            );
            box-shadow: 0 9px 25px rgba(227, 189, 104, .20);
        }

        .brand-icon svg {
            width: 35px;
            height: 35px;
        }

        .brand h1 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .brand p {
            margin-top: 6px;
            color: var(--gold-light);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.5px;
        }

        .brand-line {
            width: 55px;
            height: 3px;
            border-radius: 10px;
            margin: 18px auto 0;
            background: linear-gradient(
                90deg,
                var(--gold),
                var(--gold-light)
            );
        }

        /* WELCOME */
        .welcome {
            margin-bottom: 26px;
        }

        .welcome-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--gold-light);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .welcome h2 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #c0cde1;
            font-size: 12px;
            line-height: 1.8;
        }

        /* SESSION MESSAGE */
        .session-message {
            padding: 12px 14px;
            margin-bottom: 19px;
            border-radius: 10px;
            border: 1px solid rgba(227, 189, 104, .35);
            background: rgba(227, 189, 104, .10);
            color: var(--gold-light);
            font-size: 12px;
            line-height: 1.6;
        }

        /* FORM */
        .form-group {
            margin-bottom: 19px;
        }

        .form-label {
            display: block;
            color: #e4ebf7;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            color: var(--gold);
            pointer-events: none;
        }

        .form-input {
            display: block;
            width: 100%;
            height: 51px;
            padding: 0 45px 0 45px;
            border: 1px solid rgba(177, 198, 230, .22);
            border-radius: 11px;
            background: rgba(255, 255, 255, .075);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            outline: none;
            transition: .25s;
        }

        .form-input::placeholder {
            color: #899bb8;
        }

        .form-input:focus {
            border-color: var(--gold);
            background: rgba(255, 255, 255, .11);
            box-shadow: 0 0 0 3px rgba(227, 189, 104, .10);
        }

        .form-input:-webkit-autofill,
        .form-input:-webkit-autofill:hover,
        .form-input:-webkit-autofill:focus {
            -webkit-text-fill-color: white;
            transition: background-color 5000s ease-in-out 0s;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: #aebdd4;
            cursor: pointer;
            padding: 5px;
            transition: .2s;
        }

        .toggle-password:hover {
            color: var(--gold);
        }

        .toggle-password svg {
            width: 18px;
            height: 18px;
        }

        .error-message {
            color: var(--danger);
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .forgot {
            display: block;
            text-align: right;
            margin-top: 10px;
            color: var(--gold-light);
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .forgot:hover {
            color: white;
        }

        /* REMEMBER */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 3px 0 22px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #c2cee0;
            font-size: 11px;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: var(--gold);
            cursor: pointer;
        }

        /* BUTTON */
        .login-button {
            width: 100%;
            height: 51px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(
                110deg,
                #d5a747,
                var(--gold-light),
                #e3bd68
            );
            color: #071a3b;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .3px;
            cursor: pointer;
            box-shadow: 0 9px 22px rgba(227, 189, 104, .16);
            transition: .25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 28px rgba(227, 189, 104, .27);
        }

        .login-button svg {
            width: 17px;
            height: 17px;
            transition: .2s;
        }

        .login-button:hover svg {
            transform: translateX(4px);
        }

        /* REGISTER */
        .register {
            text-align: center;
            margin-top: 24px;
            color: #aebdd4;
            font-size: 11px;
        }

        .register-link {
            color: var(--gold-light);
            font-weight: 800;
            text-decoration: none;
            margin-left: 4px;
        }

        .register-link:hover {
            color: white;
        }

        /* FOOTER */
        .card-footer {
            border-top: 1px solid rgba(255, 255, 255, .12);
            margin-top: 25px;
            padding-top: 19px;
            text-align: center;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #bdc9dc;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .back-link:hover {
            color: var(--gold-light);
        }

        .copyright {
            margin-top: 15px;
            color: #8295b2;
            font-size: 10px;
        }

        .copyright span {
            color: var(--gold);
        }

        /* RESPONSIVE */
        @media (max-width: 520px) {
            .login-page {
                padding: 25px 16px;
                background-attachment: scroll;
            }

            .login-card {
                padding: 31px 25px 25px;
                border-radius: 20px;
            }

            .brand {
                margin-bottom: 27px;
            }

            .brand-icon {
                width: 61px;
                height: 61px;
            }

            .brand h1 {
                font-size: 24px;
            }

            .welcome h2 {
                font-size: 24px;
            }

            .welcome p {
                font-size: 11px;
            }
        }

        @media (max-width: 360px) {
            .login-card {
                padding: 27px 19px 22px;
            }

            .brand h1 {
                font-size: 22px;
            }

            .form-options {
                align-items: flex-start;
            }
        }

        @media (max-height: 720px) and (min-width: 521px) {
            .login-page {
                padding-top: 25px;
                padding-bottom: 25px;
            }

            .login-card {
                padding-top: 27px;
                padding-bottom: 22px;
            }

            .brand {
                margin-bottom: 22px;
            }

            .brand-icon {
                width: 57px;
                height: 57px;
            }

            .card-footer {
                margin-top: 19px;
            }
        }
    </style>
</head>

<body>

<main class="login-page">

    <div class="login-wrapper">

        <section class="login-card">

            <!-- IDENTITAS PERPUSTAKAAN -->
            <div class="brand">

                <div class="brand-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                    </svg>
                </div>

                <h1>LIBRARY</h1>
                <p>UNIVERSITAS PRABUMULIH</p>

                <div class="brand-line"></div>

            </div>

            <!-- SAMBUTAN -->
            <div class="welcome">

                <div class="welcome-label">
                    <span>✦</span> DIGITAL LIBRARY SYSTEM
                </div>

                <h2>Selamat Datang!</h2>

                <p>
                    Silakan masuk menggunakan akun Anda untuk menikmati
                    layanan Perpustakaan Digital Universitas Prabumulih.
                </p>

            </div>

            <!-- PESAN STATUS -->
            @if (session('status'))
                <div class="session-message">
                    {{ session('status') }}
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="form-group">

                    <label for="email" class="form-label">
                        Alamat Email
                    </label>

                    <div class="input-wrap">

                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8">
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

                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password" class="form-label">
                        Kata Sandi
                    </label>

                    <div class="input-wrap">

                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8">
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

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan kata sandi"
                        >
                            <svg id="eyeIcon" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>

                    </div>

                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot">
                            Lupa kata sandi?
                        </a>
                    @endif

                </div>

                <!-- INGAT SAYA -->
                <div class="form-options">

                    <label for="remember_me" class="remember">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                        >
                        <span>Ingat saya</span>
                    </label>

                </div>

                <!-- TOMBOL LOGIN -->
                <button type="submit" class="login-button">

                    <span>Masuk ke Akun</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>

                </button>

            </form>

            <!-- REGISTRASI -->
            <div class="register">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="register-link">
                    Daftar sekarang
                </a>
            </div>

            <!-- FOOTER -->
            <div class="card-footer">

                <a href="/" class="back-link">
                    <span>←</span>
                    Kembali ke halaman utama
                </a>

                <p class="copyright">
                    © {{ date('Y') }}
                    <span>Universitas Prabumulih</span>
                </p>

            </div>

        </section>

    </div>

</main>

<script>
    // TOMBOL TAMPILKAN / SEMBUNYIKAN PASSWORD
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        const passwordVisible = passwordInput.type === 'text';

        passwordInput.type = passwordVisible ? 'password' : 'text';

        if (passwordVisible) {
            eyeIcon.innerHTML = `
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            `;

            togglePassword.setAttribute(
                'aria-label',
                'Tampilkan kata sandi'
            );

        } else {
            eyeIcon.innerHTML = `
                <path d="m3 3 18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15.7 15.7 0 0 1-3.1 3.8"/>
                <path d="M6.2 6.2C3.5 8.1 2 12 2 12s3.5 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
            `;

            togglePassword.setAttribute(
                'aria-label',
                'Sembunyikan kata sandi'
            );
        }
    });
</script>

</body>
</html>
