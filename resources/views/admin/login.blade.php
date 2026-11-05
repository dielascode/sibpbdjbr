
@extends('layouts.fullscreen-layout')

@section('content')

<style>
    .sibpbd-login {
        min-height: 100vh;
        display: flex;
        background: #f5f6f8;
        font-family: inherit;
    }

    .sibpbd-login * {
        box-sizing: border-box;
    }

    /* BAGIAN KIRI */
    .login-left {
        width: 52%;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 35px;
        background: #ffffff;
    }

    .login-content {
        width: 100%;
        max-width: 410px;
    }

    /* BRAND */
    .login-brand {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 48px;
    }

    .brand-logo {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        border: none;
        border-radius: 0;
        overflow: visible;
    }

    .brand-logo img {
        width: 48px;
        height: 48px;
        object-fit: contain;
    }

    .brand-name {
        font-size: 21px;
        font-weight: 800;
        color: #302116;
        letter-spacing: -0.5px;
    }

    .brand-description {
        font-size: 12px;
        color: #89909b;
        margin-top: 2px;
    }

    /* HEADING */
    .login-heading {
        margin-bottom: 32px;
    }

    .login-label {
        color: #d97706;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .login-title {
        color: #282b31;
        font-size: 30px;
        font-weight: 750;
        letter-spacing: -1px;
        line-height: 1.3;
    }

    .login-subtitle {
        color: #7a808a;
        font-size: 14px;
        line-height: 1.8;
        margin-top: 10px;
    }

    /* FORM */
    .login-field {
        margin-bottom: 21px;
    }

    .login-field label {
        display: block;
        color: #424750;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 9px;
    }

    .login-input-wrapper {
        position: relative;
    }

    .login-input {
        width: 100%;
        height: 49px;
        padding: 0 15px;
        border: 1px solid #dfe2e7;
        border-radius: 9px;
        background: #ffffff;
        color: #30343b;
        font-size: 14px;
        outline: none;
        transition: all 0.2s ease;
    }

    .login-input::placeholder {
        color: #a5aab3;
    }

    .login-input:focus {
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.10);
    }

    .login-input.password {
        padding-right: 48px;
    }

    .password-toggle {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        color: #8a9099;
        cursor: pointer;
        padding: 5px;
    }

    .password-toggle:hover {
        color: #d97706;
    }

    /* BUTTON */
    .login-button {
        width: 100%;
        height: 50px;
        border: none;
        border-radius: 9px;
        background: #d97706;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 8px;
        transition: all 0.2s ease;
    }

    .login-button:hover {
        background: #b95f05;
        box-shadow: 0 5px 15px rgba(217, 119, 6, 0.20);
        transform: translateY(-1px);
    }

    .login-button:active {
        transform: translateY(0);
    }

    /* INFORMASI */
    .login-help {
        border-top: 1px solid #eceef1;
        margin-top: 30px;
        padding-top: 22px;
        text-align: center;
    }

    .login-help p {
        font-size: 13px;
        color: #737983;
        line-height: 1.8;
    }

    .login-help strong {
        color: #512710;
        font-weight: 650;
    }

    .login-footer {
        text-align: center;
        color: #a0a5ae;
        font-size: 11px;
        margin-top: 38px;
    }

    /* ALERT */
    .login-alert {
        padding: 13px 15px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .login-alert.success {
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .login-alert.error {
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    /* BAGIAN KANAN */
    .login-right {
        width: 48%;
        min-height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #43200e;
        padding: 50px;
    }

    .login-right::before {
        content: "";
        position: absolute;
        width: 480px;
        height: 480px;
        border: 1px solid rgba(255,255,255,0.09);
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .login-right::after {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        border: 1px solid rgba(255,255,255,0.09);
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .login-right-content {
        position: relative;
        z-index: 2;
        max-width: 430px;
        text-align: center;
        color: white;
    }

    .right-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border-radius: 22px;
        padding: 10px;
    }

    .right-overline {
        color: #fbbf24;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        margin-bottom: 13px;
    }

    .right-title {
        color: #ffffff;
        font-size: 43px;
        font-weight: 800;
        letter-spacing: 1px;
        line-height: 1.2;
    }

    .right-description {
        color: #e5d6cb;
        font-size: 15px;
        line-height: 1.9;
        margin-top: 22px;
    }

    .right-divider {
        width: 55px;
        height: 3px;
        background: #d97706;
        border-radius: 10px;
        margin: 30px auto;
    }

    .right-tagline {
        color: #d8bba8;
        font-size: 12px;
        letter-spacing: 1px;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .login-left {
            width: 100%;
            padding: 45px 25px;
        }

        .login-right {
            display: none;
        }

        .login-content {
            max-width: 430px;
        }
    }

    @media (max-width: 480px) {
        .login-left {
            padding: 35px 23px;
        }

        .login-brand {
            margin-bottom: 40px;
        }

        .login-title {
            font-size: 27px;
        }

        .login-subtitle {
            font-size: 13px;
        }
    }
</style>

<div class="sibpbd-login">

    {{-- BAGIAN KIRI --}}
    <section class="login-left">

        <div class="login-content">

            {{-- BRAND --}}
            <div class="login-brand">

                <div class="brand-logo">
                    <img
                        src="{{ asset('images/logo_menu-login/images-removebg-preview.png') }}"
                        alt="Logo BPBD Kabupaten Jember"
                        class="h-10 w-10 object-contain"
                    >
                </div>
                <div>
                    <div class="brand-name">SI-BPBD</div>
                    <div class="brand-description">
                        Sistem Informasi BPBD Kabupaten Jember
                    </div>
                </div>

            </div>

            {{-- HEADING --}}
            <div class="login-heading">

                <div class="login-label">
                    Selamat Datang Kembali
                </div>

                <h1 class="login-title">
                    Masuk ke Sistem
                </h1>

                <p class="login-subtitle">
                    Silakan masuk menggunakan akun yang telah
                    disediakan untuk mengakses sistem informasi
                    BPBD Kabupaten Jember.
                </p>

            </div>

            {{-- SUCCESS --}}
            @if (session('success'))
                <div class="login-alert success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR --}}
            @if (session('error'))
                <div class="login-alert error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- VALIDATION --}}
            @if ($errors->any())
                <div class="login-alert error">
                    <ul style="padding-left:18px; list-style:disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('login.process') }}"
                method="POST">

                @csrf

                {{-- EMAIL --}}
                <div class="login-field">

                    <label for="email">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="login-input"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        required
                        autofocus
                    >

                    @error('email')
                        <p style="color:#dc2626;font-size:12px;margin-top:6px;">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- PASSWORD --}}
                <div class="login-field"
                    x-data="{ showPassword: false }">

                    <label for="password">
                        Password
                    </label>

                    <div class="login-input-wrapper">

                        <input
                            :type="showPassword ? 'text' : 'password'"
                            id="password"
                            name="password"
                            class="login-input password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            @click="showPassword = !showPassword"
                            aria-label="Tampilkan atau sembunyikan password"
                        >
                            <svg x-show="!showPassword"
                                width="20" height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <svg x-show="showPassword"
                                x-cloak
                                width="20" height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.9"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a9.8 9.8 0 0 0 4-.8"/>
                            </svg>
                        </button>

                    </div>

                    @error('password')
                        <p style="color:#dc2626;font-size:12px;margin-top:6px;">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- TOMBOL MASUK --}}
                <button type="submit" class="login-button">
                    Masuk ke Sistem
                </button>

            </form>

            {{-- INFORMASI AKUN --}}
            <div class="login-help">

                <p>
                    Akun akses SI-BPBD telah disediakan
                    oleh <strong>administrator</strong>.
                </p>

                <p style="font-size:11px;color:#a0a5ae;margin-top:5px;">
                    Jika mengalami kendala login, silakan
                    hubungi administrator BPBD.
                </p>

            </div>

            {{-- FOOTER --}}
            <div class="login-footer">
                &copy; {{ date('Y') }} SI-BPBD Kabupaten Jember.
                Semua hak dilindungi.
            </div>

        </div>

    </section>


    {{-- BAGIAN KANAN --}}
    <section class="login-right">

        <div class="login-right-content">
            <div class="right-icon">
                <img
                    src="{{ asset('images/logo_menu-login/images-removebg-preview.png') }}"
                    alt="Logo BPBD Kabupaten Jember"
                    class="h-16 w-16 object-contain"
                >
            </div>

            <div class="right-overline">
                SISTEM INFORMASI
            </div>

            <h2 class="right-title">
                SI-BPBD
            </h2>

            <p class="right-description">
                Mendukung pengelolaan data, informasi,
                dan logistik kebencanaan BPBD Kabupaten
                Jember secara lebih terstruktur dan terintegrasi.
            </p>

            <div class="right-divider"></div>

            <p class="right-tagline">
                CEPAT &bull; TEPAT &bull; TERKOORDINASI
            </p>

        </div>

    </section>

</div>

@endsection
