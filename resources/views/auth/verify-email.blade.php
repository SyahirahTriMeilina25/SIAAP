<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email — SIAAP</title>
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
            max-width: 440px;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(15,37,69,0.08);
            text-align: center;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* Ikon ilustrasi */
        .illus {
            width: 80px; height: 80px;
            background: var(--cream);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            border: 2px solid var(--cream-dark);
            position: relative;
        }
        .illus-dot {
            position: absolute;
            top: 4px; right: 4px;
            width: 18px; height: 18px;
            background: var(--gold);
            border-radius: 50%;
            border: 2px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--navy);
            margin-bottom: 12px;
        }
        .form-desc {
            font-size: 13px;
            color: #7a8fa8;
            line-height: 1.7;
            margin-bottom: 28px;
            text-align: left;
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
            text-align: left;
        }

        /* Info box */
        .info-box {
            background: var(--cream);
            border: 1px solid var(--cream-dark);
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 24px;
            text-align: left;
        }
        .info-box p {
            font-size: 13px;
            color: #5a7090;
            line-height: 1.6;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .info-box p span { flex-shrink: 0; margin-top: 1px; }

        /* Tombol kirim ulang */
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
            margin-bottom: 12px;
        }
        .btn-submit:hover {
            background: var(--navy-mid);
            box-shadow: 0 6px 20px rgba(15,37,69,0.2);
            transform: translateY(-1px);
        }

        /* Tombol logout */
        .btn-logout {
            width: 100%;
            background: transparent;
            color: #8a9aaa;
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            padding: 13px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-logout:hover {
            border-color: #c0392b;
            color: #c0392b;
            background: #fef5f5;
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

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-4px); }
        }
        .illus { animation: bounce 2.5s ease-in-out infinite; }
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

    {{-- Ilustrasi --}}
    <div class="illus">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="var(--navy)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="M22 7l-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
        </svg>
        <div class="illus-dot">✉</div>
    </div>

    <h2 class="form-title">Verifikasi Email Anda</h2>

    {{-- Status sukses --}}
    @if (session('status') == 'verification-link-sent')
    <div class="alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="flex-shrink:0;margin-top:1px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        Link verifikasi baru telah dikirim ke alamat email Anda. Silakan cek inbox atau folder spam.
    </div>
    @endif

    <p class="form-desc">
        Terima kasih telah mendaftar! Sebelum mulai menggunakan sistem, mohon verifikasi alamat email Anda dengan mengklik link yang telah kami kirimkan.
    </p>

    {{-- Info box --}}
    <div class="info-box">
        <p>
            <span>📬</span>
            Cek inbox email Anda dan klik link verifikasi. Jika tidak ada, periksa folder <strong>Spam</strong> atau <strong>Junk</strong>.
        </p>
    </div>

    {{-- Kirim ulang --}}
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-submit">
            📨 Kirim Ulang Email Verifikasi
        </button>
    </form>

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Keluar dari Akun
        </button>
    </form>

    <p class="footer-note">© {{ date('Y') }} SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
</div>

</body>
</html>