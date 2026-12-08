
@extends('layouts.app')

@section('content')
<style>
    .profile-page {
        color: #10264d;
    }

    .profile-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 20px;
        color: white;
        background: linear-gradient(115deg, #091a36, #183d73 70%, #2864ad);
        box-shadow: 0 10px 25px rgba(9, 26, 54, .16);
    }

    .profile-hero::after {
        content: "⚙";
        position: absolute;
        right: 35px;
        top: -25px;
        font-size: 150px;
        color: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .profile-panel {
        overflow: hidden;
        border: 1px solid #dce6f5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(16,38,77,.06);
    }

    .profile-panel-header {
        padding: 20px 24px;
        border-bottom: 3px solid #e3bd68;
        background: #10264d;
        color: white;
    }

    .profile-panel-body {
        padding: 24px;
    }

    .profile-label {
        display: block;
        margin-bottom: 8px;
        color: #183d73;
        font-size: 13px;
        font-weight: 700;
    }

    .profile-input {
        display: block;
        width: 100%;
        border: 1px solid #cbd8eb;
        border-radius: 10px;
        padding: 11px 13px;
        background: #f7f9fd;
        color: #10264d;
        outline: none;
        transition: .2s;
    }

    .profile-input:focus {
        border-color: #2864ad;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(40,100,173,.12);
    }

    .profile-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        border: 0;
        border-radius: 10px;
        background: #10264d;
        color: white;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .profile-button:hover {
        transform: translateY(-1px);
        background: #2864ad;
    }

    .profile-button-gold {
        background: #e3bd68;
        color: #10264d;
    }

    .profile-button-gold:hover {
        background: #f0d38e;
        color: #10264d;
    }

    .profile-error {
        margin-top: 6px;
        color: #c02636;
        font-size: 12px;
    }

    .profile-success {
        padding: 11px 14px;
        border: 1px solid #a7dfc0;
        border-radius: 10px;
        background: #eaf8f0;
        color: #176b3a;
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 640px) {
        .profile-hero {
            padding: 23px 20px;
        }

        .profile-hero::after {
            right: 10px;
            font-size: 100px;
        }

        .profile-panel-body {
            padding: 18px;
        }

        .profile-panel-header {
            padding: 17px 18px;
        }

        .profile-button {
            width: 100%;
        }
    }
</style>

<div class="profile-page space-y-6">

    {{-- HEADER --}}
    <div class="profile-hero">
        <div class="relative z-10">
            <div class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#e3bd68]">
                Pengaturan Akun
            </div>

            <h1 class="text-2xl font-bold sm:text-3xl">
                Profil Saya
            </h1>

            <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100">
                Kelola informasi pribadi dan keamanan akun perpustakaan digital Anda.
            </p>
        </div>
    </div>

    {{-- INFORMASI PROFIL --}}
    <div class="profile-panel">
        <div class="profile-panel-header">
            <div class="flex items-center gap-3">
                <span class="text-2xl text-[#e3bd68]">♙</span>
                <div>
                    <h2 class="font-bold">Informasi Profil</h2>
                    <p class="mt-1 text-xs text-blue-100">
                        Perbarui nama dan alamat email akun Anda.
                    </p>
                </div>
            </div>
        </div>

        <div class="profile-panel-body">
            @if (session('status') === 'profile-updated')
                <div class="profile-success mb-5">
                    ✓ Informasi profil berhasil diperbarui.
                </div>
            @endif

            @if (Route::has('verification.send'))
                <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                    @csrf
                </form>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="profile-label">Nama Lengkap</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        class="profile-input"
                        value="{{ old('name', $user->name) }}"
                        required
                        autofocus
                        autocomplete="name"
                    >
                    @error('name')
                        <p class="profile-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="profile-label">Alamat Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="profile-input"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="username"
                    >
                    @error('email')
                        <p class="profile-error">{{ $message }}</p>
                    @enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                            Alamat email Anda belum diverifikasi.

                            @if (Route::has('verification.send'))
                                <button
                                    form="send-verification"
                                    type="submit"
                                    class="mt-1 block font-bold underline"
                                >
                                    Kirim ulang email verifikasi
                                </button>
                            @endif

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-semibold text-green-700">
                                    Link verifikasi baru telah dikirim.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="border-t border-blue-100 pt-5">
                    <button type="submit" class="profile-button profile-button-gold">
                        ✓ Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KEAMANAN AKUN / UBAH PASSWORD --}}
    <div class="profile-panel">
        <div class="profile-panel-header">
            <div class="flex items-center gap-3">
                <span class="text-2xl text-[#e3bd68]">🔒</span>
                <div>
                    <h2 class="font-bold">Keamanan Akun</h2>
                    <p class="mt-1 text-xs text-blue-100">
                        Ganti kata sandi untuk menjaga keamanan akun Anda.
                    </p>
                </div>
            </div>
        </div>

        <div class="profile-panel-body">
            @if (session('status') === 'password-updated')
                <div class="profile-success mb-5">
                    ✓ Kata sandi berhasil diperbarui.
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="update_password_current_password" class="profile-label">
                        Kata Sandi Saat Ini
                    </label>
                    <input
                        id="update_password_current_password"
                        name="current_password"
                        type="password"
                        class="profile-input"
                        autocomplete="current-password"
                    >
                    @if ($errors->updatePassword->has('current_password'))
                        <p class="profile-error">
                            {{ $errors->updatePassword->first('current_password') }}
                        </p>
                    @endif
                </div>

                <div>
                    <label for="update_password_password" class="profile-label">
                        Kata Sandi Baru
                    </label>
                    <input
                        id="update_password_password"
                        name="password"
                        type="password"
                        class="profile-input"
                        autocomplete="new-password"
                    >
                    @if ($errors->updatePassword->has('password'))
                        <p class="profile-error">
                            {{ $errors->updatePassword->first('password') }}
                        </p>
                    @endif
                </div>

                <div>
                    <label for="update_password_password_confirmation" class="profile-label">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input
                        id="update_password_password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="profile-input"
                        autocomplete="new-password"
                    >
                    @if ($errors->updatePassword->has('password_confirmation'))
                        <p class="profile-error">
                            {{ $errors->updatePassword->first('password_confirmation') }}
                        </p>
                    @endif
                </div>

                <div class="border-t border-blue-100 pt-5">
                    <button type="submit" class="profile-button">
                        🔒 Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
