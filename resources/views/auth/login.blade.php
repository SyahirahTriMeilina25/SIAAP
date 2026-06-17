<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIAAP</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:     #0f2545;
            --navy-mid: #1a3a6b;
            --cream:    #f5f0e8;
            --cream-dark: #e8e0d0;
            --gold:     #c9a84c;
            --gold-light: #e8c97a;
        }
        * { font-family: 'DM Sans', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            background: var(--cream);
        }

        /* Panel kiri */
        .left {
            width: 45%;
            background: linear-gradient(145deg, var(--navy) 0%, var(--navy-mid) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }
        .left::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 300px; height: 300px;
            border: 60px solid rgba(201,168,76,0.12);
            border-radius: 50%;
        }
        .left::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 240px; height: 240px;
            border: 50px solid rgba(201,168,76,0.08);
            border-radius: 50%;
        }
        .left-tag {
            color: var(--gold);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .left-title {
            font-family: 'Playfair Display', serif;
            color: #fff;
            font-size: 38px;
            line-height: 1.25;
            margin-bottom: 16px;
        }
        .left-title span { color: var(--gold); }
        .left-desc {
            color: rgba(255,255,255,0.5);
            font-size: 15px;
            line-height: 1.7;
            max-width: 320px;
        }
        .feature-list {
            margin-top: 36px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.7);
            font-size: 14px;
        }
        .feature-dot {
            width: 7px; height: 7px;
            background: var(--gold);
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Panel kanan */
        .right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .box {
            width: 100%;
            max-width: 420px;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 36px;
        }
        .logo-icon {
            background: var(--navy);
            border-radius: 12px;
            width: 48px; height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .logo-text p:first-child {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--navy);
            font-weight: 700;
            line-height: 1.1;
        }
        .logo-text p:last-child {
            font-size: 11px;
            color: #7a8fa8;
        }

        /* Form */
        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--navy);
            margin-bottom: 6px;
        }
        .form-sub {
            font-size: 14px;
            color: #7a8fa8;
            margin-bottom: 28px;
        }
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #3d5a8a;
            margin-bottom: 7px;
        }
        .form-input {
            width: 100%;
            background: var(--cream);
            border: 1.5px solid var(--cream-dark);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 15px;
            color: var(--navy);
            outline: none;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }
        .form-input:focus {
            border-color: #2d5499;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(45,84,153,0.08);
        }
        .form-error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Remember + lupa password */
        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #7a8fa8;
            cursor: pointer;
        }
        .remember input {
            accent-color: var(--navy);
            width: 15px; height: 15px;
        }
        .lupa {
            font-size: 13px;
            color: var(--navy-mid);
            text-decoration: none;
            font-weight: 500;
        }
        .lupa:hover { text-decoration: underline; }

        /* Tombol login */
        .btn-login {
            width: 100%;
            background: var(--navy);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0.02em;
        }
        .btn-login:hover {
            background: var(--navy-mid);
            box-shadow: 0 6px 20px rgba(15,37,69,0.2);
            transform: translateY(-1px);
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
        }
        .divider-line {
            flex: 1;
            height: 1px;
            background: var(--cream-dark);
        }
        .divider-text {
            font-size: 12px;
            color: #aab5c5;
        }

        /* Tombol register */
        .btn-register {
            width: 100%;
            background: transparent;
            color: var(--navy);
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            padding: 13px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
            text-align: center;
            text-decoration: none;
            display: block;
        }
        .btn-register:hover {
            border-color: var(--navy);
            background: rgba(15,37,69,0.04);
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            color: #aab5c5;
            margin-top: 28px;
        }

        /* Alert error */
        .alert-error {
            background: #fde8e8;
            border: 1px solid #f0b0b0;
            color: #8a1a1a;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .box { animation: fadeIn 0.4s ease; }

        /* Mobile */
        @media (max-width: 768px) {
            .left { display: none; }
            .right { padding: 24px 20px; }
        }
    </style>
</head>
<body>

{{-- Panel Kiri --}}
<div class="left">
    <h2 class="left-tag">Sistem Informasi</h2>
    <h1 class="left-title">Absensi Apel <span>Pegawai</span><br>Berbasis QR</h1>
    <p class="left-desc">Solusi modern untuk kehadiran apel pagi dan sore. Scan cepat, data akurat, rekap instan.</p>
    <div class="feature-list">
        <div class="feature-item"><div class="feature-dot"></div>Generate & cetak QR per pegawai</div>
        <div class="feature-item"><div class="feature-dot"></div>Scan via kamera HP atau laptop</div>
        <div class="feature-item"><div class="feature-dot"></div>Deteksi otomatis hadir / terlambat</div>
        <div class="feature-item"><div class="feature-dot"></div>Export rekap Excel & PDF</div>
    </div>
</div>

{{-- Panel Kanan --}}
<div class="right">
    <div class="box">

        {{-- Logo --}}
        <div class="logo">
            <div class="logo-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="logo-text">
                <p>SIAAP</p>
                <p>Sistem Informasi Absensi Apel Pegawai</p>
            </div>
        </div>

        <h2 class="form-title">Selamat Datang</h2>
        <p class="form-sub">Masuk dengan akun admin Anda</p>

        {{-- Session status --}}
        @if (session('status'))
        <div style="background:#dcf5ea;border:1px solid #a0dbb8;color:#1a6b42;border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:20px;">
            {{ session('status') }}
        </div>
        @endif

        {{-- Error --}}
        @if ($errors->any())
        <div class="alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" class="form-input"
                       placeholder="admin@instansi.go.id"
                       value="{{ old('email') }}" required autofocus>
                @error('email')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" class="form-input"
                       placeholder="••••••••" required>
                @error('password')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-row">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="lupa">Lupa kata sandi?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">Masuk ke Sistem</button>
        </form>

        {{-- Divider --}}
        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">atau</span>
            <div class="divider-line"></div>
        </div>

        {{-- Link Register --}}
        @if (Route::has('register'))
        <a href="{{ route('register') }}" class="btn-register">
            Daftar Akun Admin Baru
        </a>
        @endif

        <p class="footer-note">© {{ date('Y') }} SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
    </div>
</div>

</body>
</html>