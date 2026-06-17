<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — SIAAP</title>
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
            align-items: center;
            justify-content: center;
            background: var(--cream);
            padding: 24px;
        }

        .box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(15,37,69,0.08);
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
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

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--navy);
            margin-bottom: 8px;
        }
        .form-desc {
            font-size: 13px;
            color: #7a8fa8;
            line-height: 1.6;
            margin-bottom: 26px;
        }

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
            margin-bottom: 20px;
        }
        .form-input:focus {
            border-color: #2d5499;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(45,84,153,0.08);
        }
        .form-error {
            color: #c0392b;
            font-size: 12px;
            margin-top: -14px;
            margin-bottom: 14px;
        }

        /* Alert sukses */
        .alert-success {
            background: #dcf5ea;
            border: 1px solid #a0dbb8;
            color: #1a6b42;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.5;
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

        .link-back {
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
        .link-back:hover {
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
    </style>
</head>
<body>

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
            <p style="font-size:11px;color:#7a8fa8;">Sistem Informasi Absensi Pegawai</p>
        </div>
    </div>

    <h2 class="form-title">Lupa Kata Sandi?</h2>
    <p class="form-desc">
        Tidak masalah. Masukkan email yang terdaftar dan kami akan mengirimkan link untuk mengatur ulang kata sandi Anda.
    </p>

    {{-- Status sukses --}}
    @if (session('status'))
    <div class="alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" flex-shrink="0" style="flex-shrink:0;margin-top:1px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        {{ session('status') }}
    </div>
    @endif

    {{-- Error --}}
    @if ($errors->any())
    <div class="alert-error">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label class="form-label" for="email">Alamat Email</label>
        <input id="email" type="email" name="email" class="form-input"
               placeholder="admin@instansi.go.id"
               value="{{ old('email') }}" required autofocus>
        @error('email')
        <p class="form-error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn-submit">
            Kirim Link Reset Kata Sandi
        </button>
    </form>

    <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">ingat kata sandi?</span>
        <div class="divider-line"></div>
    </div>

    <a href="{{ route('login') }}" class="link-back">
        Kembali ke Halaman Login
    </a>

    <p class="footer-note">© {{ date('Y') }} SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
</div>

</body>
</html>