<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Kata Sandi — SIAAP</title>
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

        /* Ilustrasi */
        .illus {
            width: 72px; height: 72px;
            background: var(--cream);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            border: 2px solid var(--cream-dark);
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--navy);
            margin-bottom: 10px;
        }
        .form-desc {
            font-size: 13px;
            color: #7a8fa8;
            line-height: 1.7;
            margin-bottom: 26px;
        }

        /* Info keamanan */
        .security-bar {
            background: var(--cream);
            border: 1px solid var(--cream-dark);
            border-left: 3px solid var(--gold);
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #5a7090;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #3d5a8a;
            margin-bottom: 7px;
        }

        /* Input wrapper untuk ikon mata */
        .input-wrap {
            position: relative;
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            background: var(--cream);
            border: 1.5px solid var(--cream-dark);
            border-radius: 10px;
            padding: 12px 44px 12px 16px;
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
        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #8a9aaa;
            padding: 0;
            display: flex;
            align-items: center;
        }
        .toggle-pass:hover { color: var(--navy); }

        .form-error {
            color: #c0392b;
            font-size: 12px;
            margin-bottom: 16px;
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
            margin-top: 16px;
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
            <p style="font-size:11px;color:#7a8fa8;">Sistem Informasi Absensi Apel Pegawai</p>
        </div>
    </div>

    {{-- Ilustrasi --}}
    <div class="illus">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--navy)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
    </div>

    <h2 class="form-title">Konfirmasi Kata Sandi</h2>
    <p class="form-desc">
        Ini adalah area aman. Masukkan kata sandi Anda untuk melanjutkan ke halaman berikutnya.
    </p>

    {{-- Bar keamanan --}}
    <div class="security-bar">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2.2" stroke-linecap="round" style="flex-shrink:0;">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Sesi Anda terproteksi. Konfirmasi diperlukan untuk keamanan akun.
    </div>

    {{-- Error --}}
    @if ($errors->any())
    <div class="alert-error">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <label class="form-label" for="password">Kata Sandi</label>
        <div class="input-wrap">
            <input id="password" type="password" name="password" class="form-input"
                   placeholder="Masukkan kata sandi Anda"
                   required autocomplete="current-password">
            <button type="button" class="toggle-pass" onclick="togglePassword()">
                <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        @error('password')
        <p class="form-error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn-submit">
            🔓 Konfirmasi & Lanjutkan
        </button>
    </form>

    <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">atau</span>
        <div class="divider-line"></div>
    </div>

    <a href="{{ route('login') }}" class="link-back">
        Kembali ke Login
    </a>

    <p class="footer-note">© {{ date('Y') }} SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
        `;
    } else {
        input.type = 'password';
        icon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
        `;
    }
}
</script>

</body>
</html>