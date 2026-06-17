<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin — SIAAP</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:       #0f2545;
            --navy-mid:   #1a3a6b;
            --cream:      #f5f0e8;
            --cream-dark: #e8e0d0;
            --gold:       #c9a84c;
        }
        * { font-family: 'DM Sans', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            background: var(--cream);
        }

        /* Panel kiri */
        .left {
            width: 40%;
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
            width: 280px; height: 280px;
            border: 55px solid rgba(201,168,76,0.1);
            border-radius: 50%;
        }
        .left::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 220px; height: 220px;
            border: 45px solid rgba(201,168,76,0.07);
            border-radius: 50%;
        }
        .left-tag {
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }
        .left-title {
            font-family: 'Playfair Display', serif;
            color: #fff;
            font-size: 32px;
            line-height: 1.3;
            margin-bottom: 14px;
        }
        .left-title span { color: var(--gold); }
        .left-desc {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
            line-height: 1.7;
        }
        .steps {
            margin-top: 32px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .step-num {
            width: 22px; height: 22px;
            background: var(--gold);
            color: var(--navy);
            border-radius: 50%;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .step-text {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            line-height: 1.5;
        }

        /* Panel kanan */
        .right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            overflow-y: auto;
        }
        .box {
            width: 100%;
            max-width: 420px;
            padding: 8px 0;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        .logo-icon {
            background: var(--navy);
            border-radius: 12px;
            width: 46px; height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Form */
        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--navy);
            margin-bottom: 5px;
        }
        .form-sub {
            font-size: 14px;
            color: #7a8fa8;
            margin-bottom: 26px;
        }
        .form-group { margin-bottom: 16px; }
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

        /* Tombol */
        .btn-submit {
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
            margin-top: 8px;
            letter-spacing: 0.02em;
        }
        .btn-submit:hover {
            background: var(--navy-mid);
            box-shadow: 0 6px 20px rgba(15,37,69,0.2);
            transform: translateY(-1px);
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }
        .divider-line { flex: 1; height: 1px; background: var(--cream-dark); }
        .divider-text { font-size: 12px; color: #aab5c5; }

        /* Link login */
        .link-login {
            display: block;
            width: 100%;
            text-align: center;
            background: transparent;
            color: var(--navy);
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            padding: 13px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .link-login:hover {
            border-color: var(--navy);
            background: rgba(15,37,69,0.04);
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            color: #aab5c5;
            margin-top: 24px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .box { animation: fadeIn 0.4s ease; }

        /* Mobile */
        @media (max-width: 768px) {
            .left { display: none; }
            .right { padding: 24px 20px; align-items: flex-start; padding-top: 40px; }
        }
    </style>
</head>
<body>

{{-- Panel Kiri --}}
<div class="left">
    <p class="left-tag">Panduan Registrasi</p>
    <h1 class="left-title">Buat Akun <span>Admin</span> Baru</h1>
    <p class="left-desc">Akun admin digunakan untuk mengelola seluruh data pegawai dan absensi dalam sistem SIAAP.</p>

    <div class="steps">
        <div class="step-item">
            <div class="step-num">1</div>
            <p class="step-text">Isi nama lengkap, email, dan kata sandi yang kuat</p>
        </div>
        <div class="step-item">
            <div class="step-num">2</div>
            <p class="step-text">Klik "Buat Akun" — kamu langsung masuk ke dashboard</p>
        </div>
        <div class="step-item">
            <div class="step-num">3</div>
            <p class="step-text">Mulai daftarkan pegawai dan cetak QR untuk absensi</p>
        </div>
        <div class="step-item">
            <div class="step-num">4</div>
            <p class="step-text">Setelah akun dibuat, nonaktifkan halaman register ini untuk keamanan</p>
        </div>
    </div>
</div>

{{-- Panel Kanan --}}
<div class="right">
    <div class="box">

        {{-- Logo --}}
        <div class="logo">
            <div class="logo-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div>
                <p style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);font-weight:700;line-height:1.1;">SIAAP</p>
                <p style="font-size:11px;color:#7a8fa8;">Sistem Informasi Absensi Apel Pegawai</p>
            </div>
        </div>

        <h2 class="form-title">Buat Akun Admin</h2>
        <p class="form-sub">Isi data di bawah untuk mendaftar</p>

        {{-- Error --}}
        @if ($errors->any())
        <div class="alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input"
                       placeholder="Nama admin"
                       value="{{ old('name') }}" required autofocus>
                @error('name')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input"
                       placeholder="admin@instansi.go.id"
                       value="{{ old('email') }}" required>
                @error('email')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Kata Sandi</label>
                <input type="password" name="password" class="form-input"
                       placeholder="Minimal 8 karakter" required>
                @error('password')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-input"
                       placeholder="Ulangi kata sandi" required>
            </div>

            <button type="submit" class="btn-submit">
                Buat Akun & Masuk ke Sistem
            </button>
        </form>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">sudah punya akun?</span>
            <div class="divider-line"></div>
        </div>

        <a href="{{ route('login') }}" class="link-login">
            Masuk di Sini
        </a>

        <p class="footer-note">© {{ date('Y') }} SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
    </div>
</div>

</body>
</html>