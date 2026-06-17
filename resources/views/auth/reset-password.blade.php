<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi — SIAAP</title>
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
            margin-bottom: 32px;
        }
        .tips {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .tip-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .tip-icon {
            width: 28px; height: 28px;
            background: rgba(201,168,76,0.15);
            border: 1px solid rgba(201,168,76,0.3);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tip-text {
            font-size: 13px;
            color: rgba(255,255,255,0.65);
            line-height: 1.5;
            padding-top: 4px;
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
            width: 46px; height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Ilustrasi */


        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--navy);
            margin-bottom: 8px;
        }
        .form-desc {
            font-size: 13px;
            color: #7a8fa8;
            line-height: 1.7;
            margin-bottom: 28px;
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

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #3d5a8a;
            margin-bottom: 7px;
        }

        /* Input dengan ikon mata */
        .input-wrap {
            position: relative;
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
        .form-input.no-icon {
            padding-right: 16px;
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
            transition: color 0.2s;
        }
        .toggle-pass:hover { color: var(--navy); }
        .form-error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Kekuatan password */
        .strength-bar {
            height: 4px;
            border-radius: 4px;
            background: var(--cream-dark);
            margin-top: 8px;
            overflow: hidden;
        }
        .strength-fill {
            height: 100%;
            border-radius: 4px;
            width: 0%;
            transition: all 0.3s;
        }
        .strength-text {
            font-size: 11px;
            margin-top: 4px;
            font-weight: 500;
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
            margin-top: 8px;
        }
        .btn-submit:hover {
            background: var(--navy-mid);
            box-shadow: 0 6px 20px rgba(15,37,69,0.2);
            transform: translateY(-1px);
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

        @media (max-width: 768px) {
            .left { display: none; }
            .right { padding: 24px 20px; }
        }
    </style>
</head>
<body>

{{-- Panel Kiri --}}
<div class="left">
    <p class="left-tag">Keamanan Akun</p>
    <h1 class="left-title">Buat Kata Sandi <span>Baru</span></h1>
    <p class="left-desc">Pastikan kata sandi baru Anda kuat dan tidak digunakan di tempat lain.</p>

    <div class="tips">
        <div class="tip-item">
            <div class="tip-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <p class="tip-text">Minimal 8 karakter</p>
        </div>
        <div class="tip-item">
            <div class="tip-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <p class="tip-text">Kombinasi huruf besar, huruf kecil, dan angka</p>
        </div>
        <div class="tip-item">
            <div class="tip-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <p class="tip-text">Jangan gunakan kata sandi yang sama dengan sebelumnya</p>
        </div>
        <div class="tip-item">
            <div class="tip-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <p class="tip-text">Simpan kata sandi di tempat yang aman</p>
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
                <p style="font-size:11px;color:#7a8fa8;">Sistem Informasi Absensi Pegawai</p>
            </div>
        </div>

        {{-- Ilustrasi --}}


        <h2 class="form-title">Buat Kata Sandi Baru</h2>
        <p class="form-desc">Masukkan kata sandi baru untuk akun Anda.</p>

        {{-- Error --}}
        @if ($errors->any())
        <div class="alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" class="form-input no-icon"
                       value="{{ old('email', $request->email) }}"
                       required autofocus autocomplete="username">
                @error('email')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password baru --}}
            <div class="form-group">
                <label class="form-label" for="password">Kata Sandi Baru</label>
                <div class="input-wrap">
                    <input id="password" type="password" name="password" class="form-input"
                           placeholder="Minimal 8 karakter"
                           required autocomplete="new-password"
                           oninput="cekKekuatan(this.value)">
                    <button type="button" class="toggle-pass" onclick="togglePass('password', 'eye1')">
                        <svg id="eye1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                {{-- Bar kekuatan --}}

                <p class="strength-text" id="strength-text" style="color:#aab5c5;"></p>
                @error('password')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi password --}}
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                <div class="input-wrap">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="form-input" placeholder="Ulangi kata sandi baru"
                           required autocomplete="new-password">
                    <button type="button" class="toggle-pass" onclick="togglePass('password_confirmation', 'eye2')">
                        <svg id="eye2" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                🔐 Simpan Kata Sandi Baru
            </button>
        </form>

        <p class="footer-note">© {{ date('Y') }} SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
    </div>
</div>

<script>
// Toggle show/hide password
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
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

// Indikator kekuatan password
function cekKekuatan(val) {
    const fill = document.getElementById('strength-fill');
    const text = document.getElementById('strength-text');
    let score = 0;

    if (val.length >= 8)                    score++;
    if (val.length >= 12)                   score++;
    if (/[A-Z]/.test(val))                  score++;
    if (/[0-9]/.test(val))                  score++;
    if (/[^A-Za-z0-9]/.test(val))          score++;

    if (val.length === 0) {
        fill.style.width = '0%';
        text.textContent = '';
        return;
    }

    const level = [
        { w: '20%', color: '#c0392b', label: 'Sangat lemah' },
        { w: '40%', color: '#e67e22', label: 'Lemah' },
        { w: '60%', color: '#f1c40f', label: 'Cukup' },
        { w: '80%', color: '#2ecc71', label: 'Kuat' },
        { w: '100%', color: '#1a6b42', label: 'Sangat kuat' },
    ];

    const idx = Math.min(score - 1, 4);
    fill.style.width      = level[idx].w;
    fill.style.background = level[idx].color;
    text.textContent      = level[idx].label;
    text.style.color      = level[idx].color;
}
</script>

</body>
</html>