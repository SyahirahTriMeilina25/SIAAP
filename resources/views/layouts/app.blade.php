<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Absensi') — SIAAP</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --navy:       #0f2545;
            --navy-mid:   #1a3a6b;
            --navy-light: #2d5499;
            --cream:      #f5f0e8;
            --cream-dark: #e8e0d0;
            --cream-deep: #d4c9b0;
            --gold:       #c9a84c;
            --gold-light: #e8c97a;
            --text-dark:  #0f2545;
            --text-mid:   #3d5a8a;
            --text-muted: #7a8fa8;
        }
        * { font-family: 'DM Sans', sans-serif; }
        h1, h2, .font-display { font-family: 'Playfair Display', serif; }
        body { background-color: var(--cream); color: var(--text-dark); }

        /* ===== SIDEBAR ===== */
        #sidebar {
            background: linear-gradient(160deg, var(--navy) 0%, var(--navy-mid) 100%);
            min-height: 100vh;
            width: 260px;
            position: fixed;
            left: 0; top: 0;
            z-index: 50;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        .sidebar-logo { border-bottom: 1px solid rgba(255,255,255,0.08); }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 20px; border-radius: 10px; margin: 2px 12px;
            color: rgba(255,255,255,0.65); font-size: 14px;
            text-decoration: none; transition: all 0.2s;
        }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-item.active { background: var(--gold); color: var(--navy); font-weight: 600; }
        .nav-item svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
        .nav-section-label {
            font-size: 10px; font-weight: 600; letter-spacing: 0.12em;
            text-transform: uppercase; color: rgba(255,255,255,0.28);
            padding: 18px 20px 6px; margin: 0 12px;
        }

        /* Overlay mobile */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 40;
        }
        #sidebar-overlay.show { display: block; }

        /* ===== MAIN ===== */
        #main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: var(--cream);
            border-bottom: 1px solid var(--cream-dark);
            height: 64px;
            position: sticky;
            top: 0; z-index: 39;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }

        /* ===== CARDS ===== */
        .card { background: #fff; border: 1px solid var(--cream-dark); border-radius: 16px; overflow: hidden; }
        .card-header { background: var(--navy); color: #fff; padding: 18px 24px; }
        .stat-card {
            background: #fff; border: 1px solid var(--cream-dark); border-radius: 14px;
            padding: 20px 24px; position: relative; overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(15,37,69,0.08); }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
        .stat-card.blue::before  { background: var(--navy-light); }
        .stat-card.gold::before  { background: var(--gold); }
        .stat-card.green::before { background: #2e7d5e; }
        .stat-card.red::before   { background: #c0392b; }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: var(--navy); color: #fff; padding: 10px 20px; border-radius: 8px;
            font-size: 14px; font-weight: 500; border: none; cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; text-decoration: none;
        }
        .btn-primary:hover { background: var(--navy-mid); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(15,37,69,0.2); }
        .btn-gold {
            background: var(--gold); color: var(--navy); padding: 10px 20px; border-radius: 8px;
            font-size: 14px; font-weight: 600; border: none; cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; text-decoration: none;
        }
        .btn-gold:hover { background: var(--gold-light); box-shadow: 0 4px 12px rgba(201,168,76,0.35); }
        .btn-outline {
            background: transparent; color: var(--navy); padding: 9px 18px; border-radius: 8px;
            font-size: 14px; font-weight: 500; border: 1.5px solid var(--cream-deep); cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; text-decoration: none;
        }
        .btn-outline:hover { border-color: var(--navy); background: rgba(15,37,69,0.04); }

        /* ===== FORM ===== */
        .form-input {
            width: 100%; background: var(--cream); border: 1.5px solid var(--cream-deep);
            border-radius: 8px; padding: 10px 14px; font-size: 14px; color: var(--text-dark);
            transition: all 0.2s; outline: none;
        }
        .form-input:focus { border-color: var(--navy-light); background: #fff; box-shadow: 0 0 0 3px rgba(45,84,153,0.08); }
        .form-label { font-size: 13px; font-weight: 500; color: var(--text-mid); margin-bottom: 6px; display: block; }

        /* ===== TABLE ===== */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            background: var(--navy); color: rgba(255,255,255,0.85);
            font-size: 12px; font-weight: 600; letter-spacing: 0.06em;
            text-transform: uppercase; padding: 13px 16px; text-align: left;
        }
        .data-table tbody tr { border-bottom: 1px solid var(--cream-dark); transition: background 0.15s; }
        .data-table tbody tr:hover { background: var(--cream); }
        .data-table tbody td { padding: 13px 16px; font-size: 14px; }
        .data-table tbody tr:last-child { border-bottom: none; }

        /* ===== BADGE ===== */
        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-hadir     { background: #dcf5ea; color: #1a6b42; }
        .badge-terlambat { background: #fef3dc; color: #8a5a00; }
        .badge-pagi      { background: #ddeeff; color: #1a4a8a; }
        .badge-sore      { background: #ede8f5; color: #4a2080; }

        /* ===== ALERT ===== */
        .alert-success { background: #dcf5ea; border: 1px solid #a0dbb8; color: #1a6b42; border-radius: 10px; padding: 14px 18px; font-size: 14px; }
        .alert-error   { background: #fde8e8; border: 1px solid #f0b0b0; color: #8a1a1a; border-radius: 10px; padding: 14px 18px; font-size: 14px; }

        /* ===== ANIMATION ===== */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .page-content { animation: fadeUp 0.35s ease forwards; }

        /* ===== HAMBURGER ===== */
        .hamburger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            color: var(--navy);
            margin-right: 12px;
        }
        .hamburger:hover { background: var(--cream-dark); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
                width: 260px;
            }
            #sidebar.open {
                transform: translateX(0);
                box-shadow: 4px 0 20px rgba(0,0,0,0.2);
            }
            #main-content {
                margin-left: 0;
            }
            .hamburger { display: flex; align-items: center; justify-content: center; }
            .topbar { padding: 0 16px; }
            .page-content { padding: 16px !important; }
            .alert-box { margin: 12px 16px 0 !important; }

            /* Sembunyikan nama user di HP, tampilkan avatar saja */
            .user-name { display: none; }

            /* Jam lebih kecil */
            #live-clock { font-size: 12px !important; padding: 5px 10px !important; }
        }

        @media (max-width: 480px) {
            .topbar-title { font-size: 15px !important; }
            .topbar-sub   { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Overlay untuk mobile --}}
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

{{-- Sidebar --}}
<aside id="sidebar">
    <div class="sidebar-logo px-6 py-5">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="background:var(--gold);border-radius:10px;width:38px;height:38px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0f2545" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div>
                <p style="font-family:'Playfair Display',serif;color:#fff;font-weight:700;font-size:16px;line-height:1.1;">SIAAP</p>
                <p style="color:rgba(255,255,255,0.4);font-size:9px;">Sistem Informasi Absensi Apel Pegawai</p>
            </div>
        </div>
    </div>

    <nav style="margin-top:16px;padding-bottom:80px;">
        <p class="nav-section-label">Utama</p>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" onclick="closeSidebar()">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="{{ route('absensi.scan') }}" class="nav-item {{ request()->routeIs('absensi.scan') ? 'active' : '' }}" onclick="closeSidebar()">
            <svg viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><line x1="7" y1="12" x2="17" y2="12"/></svg>
            Scan Absensi
        </a>

        <p class="nav-section-label">Data Master</p>
        <a href="{{ route('pegawai.index') }}" class="nav-item {{ request()->routeIs('pegawai.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Data Pegawai
        </a>
        <a href="{{ route('izin.index') }}" class="nav-item {{ request()->routeIs('izin.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>
            Izin & Ketidakhadiran
        </a>

        <p class="nav-section-label">Laporan</p>
        <a href="{{ route('absensi.rekap') }}" class="nav-item {{ request()->routeIs('absensi.rekap') ? 'active' : '' }}" onclick="closeSidebar()">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
            Rekap Absensi
        </a>

        <div style="position:absolute;bottom:0;width:100%;padding:12px;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item" style="width:100%;border:none;background:none;cursor:pointer;color:rgba(255,255,255,0.45);">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </nav>
</aside>

{{-- Main Content --}}
<div id="main-content">
    <header class="topbar">
        <div style="display:flex;align-items:center;min-width:0;">
            {{-- Hamburger --}}
            <button class="hamburger" onclick="toggleSidebar()">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
            <div style="min-width:0;">
                <h1 class="topbar-title" style="font-family:'Playfair Display',serif;font-size:18px;color:var(--navy);line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    @yield('page-title','Dashboard')
                </h1>
                <p class="topbar-sub" style="font-size:12px;color:var(--text-muted);">@yield('page-subtitle','')</p>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;">
            <div id="live-clock" style="background:var(--navy);color:var(--gold);border-radius:8px;padding:6px 14px;font-size:13px;font-weight:600;"></div>
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="background:var(--navy);color:var(--gold);width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <span class="user-name" style="font-size:13px;font-weight:500;">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </div>
    </header>

    @if(session('success'))
    <div class="alert-box" style="margin:20px 24px 0;">
        <div class="alert-success">✓ {{ session('success') }}</div>
    </div>
    @endif
    @if(session('error'))
    <div class="alert-box" style="margin:20px 24px 0;">
        <div class="alert-error">⚠ {{ session('error') }}</div>
    </div>
    @endif

    <main class="page-content" style="padding:24px;">
        @yield('content')
    </main>
</div>

<script>
// Clock
function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2,'0');
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');
    const el = document.getElementById('live-clock');
    if (el) el.textContent = h+':'+m+':'+s;
}
updateClock(); setInterval(updateClock, 1000);

// Sidebar toggle
function toggleSidebar() {
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
}
function closeSidebar() {
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebar-overlay');
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
}
</script>
@stack('scripts')
</body>
</html>