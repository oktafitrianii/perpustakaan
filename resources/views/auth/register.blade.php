
<x-guest-layout>
    <style>
        .register-background {
            min-height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 28px 15px;
            background:
                linear-gradient(120deg, rgba(5, 20, 49, .91), rgba(12, 43, 91, .82), rgba(5, 20, 49, .91)),
                url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'DM Sans', sans-serif;
        }

        .register-card {
            width: 100%;
            max-width: 540px;
            margin: auto;
            overflow: hidden;
            border: 1px solid rgba(227, 189, 104, .35);
            border-radius: 18px;
            background: linear-gradient(145deg, #10264d, #091a36);
            box-shadow: 0 22px 60px rgba(0, 0, 0, .4);
        }

        .register-heading {
            text-align: center;
            padding: 23px 25px 19px;
            background: linear-gradient(120deg, #183d73, #10264d);
            border-bottom: 1px solid rgba(227, 189, 104, .28);
        }

        .register-logo {
            width: 48px;
            height: 48px;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: #f5dfa1;
            background: rgba(227, 189, 104, .13);
            border: 1px solid rgba(227, 189, 104, .45);
            font-size: 23px;
        }

        .register-title {
            font-family: 'Playfair Display', serif;
            color: #fff;
            font-size: 25px;
            font-weight: 700;
        }

        .register-subtitle {
            color: #cbd8ed;
            font-size: 11px;
            line-height: 1.6;
            margin-top: 5px;
        }

        .register-line {
            width: 58px;
            height: 3px;
            margin: 12px auto 0;
            border-radius: 10px;
            background: #e3bd68;
        }

        .register-content {
            padding: 22px 27px 24px;
        }

        .register-section-title {
            color: #f5dfa1;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .9px;
            text-transform: uppercase;
            margin-bottom: 13px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(227, 189, 104, .2);
        }

        .register-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px 15px;
        }

        .register-field label {
            display: block;
            color: #e5edf9;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .register-field input,
        .register-field select,
        .register-field textarea {
            width: 100%;
            border: 1px solid rgba(180, 199, 226, .25);
            border-radius: 9px;
            background: rgba(255, 255, 255, .08);
            color: #fff;
            padding: 10px 11px;
            font-size: 12px;
            outline: none;
            transition: .2s ease;
        }

        .register-field input,
        .register-field select {
            min-height: 40px;
        }

        .register-field textarea {
            min-height: 65px;
            resize: vertical;
        }

        .register-field input::placeholder,
        .register-field textarea::placeholder {
            color: #9eafc9;
        }

        .register-field input:focus,
        .register-field select:focus,
        .register-field textarea:focus {
            border-color: #e3bd68;
            box-shadow: 0 0 0 3px rgba(227, 189, 104, .12);
        }

        .register-field select option {
            color: #10264d;
            background: #fff;
        }

        .register-error {
            color: #fca5a5;
            font-size: 10px;
            margin-top: 4px;
        }

        .register-full {
            grid-column: 1 / -1;
        }

        .register-password {
            position: relative;
        }

        .register-password input {
            padding-right: 57px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 9px;
            transform: translateY(-50%);
            color: #f5dfa1;
            background: transparent;
            border: 0;
            font-size: 9px;
            font-weight: 700;
            cursor: pointer;
        }

        .register-submit {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(110deg, #e3bd68, #f5dfa1);
            color: #10264d;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .3px;
            cursor: pointer;
            transition: .2s ease;
        }

        .register-submit:hover {
            background: linear-gradient(110deg, #f5dfa1, #e3bd68);
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(227, 189, 104, .2);
        }

        .register-login {
            text-align: center;
            color: #cbd8ed;
            font-size: 11px;
            margin-top: 16px;
        }

        .register-login a {
            color: #f5dfa1;
            font-weight: 700;
            text-decoration: none;
        }

        .register-login a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .register-footer {
            text-align: center;
            color: #8fa3c3;
            font-size: 10px;
            padding: 0 15px 17px;
        }

        @media (max-width: 600px) {
            .register-background {
                padding: 16px 11px;
                background-attachment: scroll;
                align-items: flex-start;
            }

            .register-card {
                max-width: 440px;
                border-radius: 15px;
            }

            .register-heading {
                padding: 20px 17px 17px;
            }

            .register-title {
                font-size: 22px;
            }

            .register-content {
                padding: 19px 17px 21px;
            }

            .register-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .register-full {
                grid-column: auto;
            }
        }

        @media (max-width: 360px) {
            .register-content {
                padding-left: 14px;
                padding-right: 14px;
            }

            .register-title {
                font-size: 20px;
            }
        }
    </style>

    <div class="register-background">
        <div class="register-card">

            <div class="register-heading">
                <div class="register-logo">✦</div>

                <h1 class="register-title">Pendaftaran Anggota</h1>

                <p class="register-subtitle">
                    Sistem Informasi Perpustakaan Digital<br>
                    Universitas Prabumulih
                </p>

                <div class="register-line"></div>
            </div>

            <div class="register-content">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <h2 class="register-section-title">
                        Informasi Identitas Anggota
                    </h2>

                    <div class="register-grid">

                        <div class="register-field">
                            <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
                            <input
                                id="nim"
                                type="text"
                                name="nim"
                                value="{{ old('nim') }}"
                                required
                                autofocus
                                placeholder="Masukkan NIM"
                            >
                            @error('nim')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="register-field">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input
                                id="nama_lengkap"
                                type="text"
                                name="nama_lengkap"
                                value="{{ old('nama_lengkap') }}"
                                required
                                placeholder="Masukkan nama lengkap"
                            >
                            @error('nama_lengkap')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="register-field">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>
                                    Laki-laki
                                </option>
                                <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenis_kelamin')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="register-field">
                            <label for="no_telepon">Nomor Telepon</label>
                            <input
                                id="no_telepon"
                                type="tel"
                                name="no_telepon"
                                value="{{ old('no_telepon') }}"
                                required
                                placeholder="Masukkan nomor telepon"
                            >
                            @error('no_telepon')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="register-field register-full">
                            <label for="alamat">Alamat Lengkap</label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="2"
                                required
                                placeholder="Masukkan alamat lengkap"
                            >{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <h2 class="register-section-title" style="margin-top: 21px;">
                        Informasi Akun
                    </h2>

                    <div class="register-grid">

                        <div class="register-field register-full">
                            <label for="email">Alamat Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="contoh@email.com"
                            >
                            @error('email')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="register-field">
                            <label for="password">Password</label>
                            <div class="register-password">
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Buat password"
                                >
                                <button
                                    type="button"
                                    class="password-toggle"
                                    onclick="togglePassword('password', this)"
                                >LIHAT</button>
                            </div>
                            @error('password')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="register-field">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <div class="register-password">
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                >
                                <button
                                    type="button"
                                    class="password-toggle"
                                    onclick="togglePassword('password_confirmation', this)"
                                >LIHAT</button>
                            </div>
                            @error('password_confirmation')
                                <p class="register-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div style="margin-top: 22px;">
                        <button type="submit" class="register-submit">
                            DAFTAR SEKARANG
                        </button>
                    </div>

                    <div class="register-login">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}">Masuk di sini</a>
                    </div>

                </form>
            </div>

            <div class="register-footer">
                © {{ date('Y') }} Perpustakaan Digital Universitas Prabumulih
            </div>

        </div>
    </div>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'SEMBUNYI';
            } else {
                input.type = 'password';
                button.textContent = 'LIHAT';
            }
        }
    </script>
</x-guest-layout>
