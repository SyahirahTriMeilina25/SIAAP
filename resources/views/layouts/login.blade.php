<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIAAP</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0f2545; --navy-mid:#1a3a6b; --cream:#f5f0e8; --cream-dark:#e8e0d0; --gold:#c9a84c; }
        * { font-family:'DM Sans',sans-serif; margin:0; padding:0; box-sizing:border-box; }
        body { min-height:100vh; display:flex; background:var(--cream); }
        .left {
            width:45%; background:linear-gradient(145deg,var(--navy) 0%,var(--navy-mid) 100%);
            display:flex; flex-direction:column; justify-content:center; padding:60px;
            position:relative; overflow:hidden;
        }
        .left::before { content:''; position:absolute; top:-80px; right:-80px; width:300px; height:300px; border:60px solid rgba(201,168,76,0.12); border-radius:50%; }
        .left::after  { content:''; position:absolute; bottom:-60px; left:-60px; width:240px; height:240px; border:50px solid rgba(201,168,76,0.08); border-radius:50%; }
        .right { flex:1; display:flex; align-items:center; justify-content:center; padding:40px; }
        .box { width:100%; max-width:400px; }
        .form-label { display:block; font-size:13px; font-weight:500; color:#3d5a8a; margin-bottom:7px; }
        .form-input { width:100%; background:var(--cream); border:1.5px solid var(--cream-dark); border-radius:10px; padding:12px 16px; font-size:15px; color:var(--navy); outline:none; transition:all 0.2s; }
        .form-input:focus { border-color:#2d5499; background:#fff; box-shadow:0 0 0 3px rgba(45,84,153,0.08); }
        .btn { width:100%; background:var(--navy); color:#fff; border:none; border-radius:10px; padding:14px; font-size:15px; font-weight:600; cursor:pointer; transition:all 0.2s; margin-top:8px; }
        .btn:hover { background:var(--navy-mid); box-shadow:0 6px 20px rgba(15,37,69,0.2); transform:translateY(-1px); }
        @keyframes fadeIn { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .box { animation:fadeIn 0.4s ease; }
        @media(max-width:768px) { .left{display:none;} }
    </style>
</head>
<body>
<div class="left">
    <p style="color:var(--gold);font-size:12px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:20px;">Sistem Informasi</p>
    <h1 style="font-family:'Playfair Display',serif;color:#fff;font-size:38px;line-height:1.25;margin-bottom:16px;">Absensi <span style="color:var(--gold);">Pegawai</span><br>Berbasis QR</h1>
    <p style="color:rgba(255,255,255,0.5);font-size:15px;line-height:1.7;">Solusi modern untuk kehadiran apel pagi dan sore. Scan cepat, data akurat, rekap instan.</p>
    <div style="margin-top:36px;display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.7);font-size:14px;"><div style="width:7px;height:7px;background:var(--gold);border-radius:50%;flex-shrink:0;"></div>Generate & cetak QR per pegawai</div>
        <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.7);font-size:14px;"><div style="width:7px;height:7px;background:var(--gold);border-radius:50%;flex-shrink:0;"></div>Scan via kamera HP atau laptop</div>
        <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.7);font-size:14px;"><div style="width:7px;height:7px;background:var(--gold);border-radius:50%;flex-shrink:0;"></div>Deteksi otomatis hadir / terlambat</div>
        <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.7);font-size:14px;"><div style="width:7px;height:7px;background:var(--gold);border-radius:50%;flex-shrink:0;"></div>Export rekap Excel & PDF</div>
    </div>
</div>

<div class="right">
    <div class="box">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:32px;">
            <div style="background:var(--navy);border-radius:12px;width:46px;height:46px;display:flex;align-items:center;justify-content:center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div>
                <p style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);font-weight:700;line-height:1.1;">SIAAP</p>
                <p style="font-size:11px;color:#7a8fa8;">Sistem Informasi Absensi Pegawai</p>
            </div>
        </div>

        <h2 style="font-family:'Playfair Display',serif;font-size:26px;color:var(--navy);margin-bottom:6px;">Selamat Datang</h2>
        <p style="font-size:14px;color:#7a8fa8;margin-bottom:28px;">Masuk dengan akun admin Anda</p>

        @if($errors->any())
        <div style="background:#fde8e8;border:1px solid #f0b0b0;color:#8a1a1a;border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:20px;">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div style="margin-bottom:18px;">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" placeholder="admin@instansi.go.id" value="{{ old('email') }}" required autofocus>
            </div>
            <div style="margin-bottom:20px;">
                <label class="form-label">Kata Sandi</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:24px;">
                <input type="checkbox" name="remember" id="rem" style="accent-color:var(--navy);width:15px;height:15px;">
                <label for="rem" style="font-size:13px;color:#7a8fa8;cursor:pointer;">Ingat saya</label>
            </div>
            <button type="submit" class="btn">Masuk ke Sistem</button>
        </form>

        <p style="text-align:center;font-size:12px;color:#aab5c5;margin-top:24px;">© {{ date('Y') }} SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
    </div>
</div>
</body>
</html>