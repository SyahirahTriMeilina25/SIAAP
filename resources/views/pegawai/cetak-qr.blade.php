<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR — {{ $pegawai->nama }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0f2545; --gold:#c9a84c; --cream:#f5f0e8; --cream-dark:#e8e0d0; }
        * { font-family:'DM Sans',sans-serif; margin:0; padding:0; box-sizing:border-box; }

        body {
            background: #ddd8ce;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 16px;
        }

        /* Tombol kontrol */
        .controls {
            display: flex;
            gap: 12px;
            margin-bottom: 28px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-print {
            background: var(--navy); color: #fff;
            border: none; border-radius: 10px;
            padding: 12px 28px; font-size: 15px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; gap: 8px;
            transition: all 0.2s;
        }
        .btn-print:hover { opacity: 0.88; transform: translateY(-1px); }
        .btn-back {
            background: #fff; color: var(--navy);
            border: 2px solid var(--cream-dark); border-radius: 10px;
            padding: 12px 28px; font-size: 15px; font-weight: 600;
            cursor: pointer; text-decoration: none; display: flex; align-items: center; gap: 8px;
            transition: all 0.2s;
        }
        .btn-back:hover { border-color: var(--navy); }

        /* Kartu utama */
        .kartu {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 360px;
            overflow: hidden;
        }

        /* Header kartu — warna navy */
        .kartu-header {
            background: linear-gradient(135deg, var(--navy) 0%, #1a3a6b 100%);
            padding: 24px 24px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .kartu-instansi {
            color: rgba(255,255,255,0.5);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .kartu-judul {
            font-family: 'Playfair Display', serif;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
        }
        .kartu-badge {
            background: var(--gold);
            color: var(--navy);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 5px 10px;
            border-radius: 6px;
        }

        /* QR besar di tengah */
        .kartu-qr {
            background: var(--cream);
            padding: 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            border-bottom: 2px dashed var(--cream-dark);
        }
        .kartu-qr img {
            width: 200px;
            height: 200px;
            border-radius: 12px;
            border: 3px solid var(--navy);
            padding: 8px;
            background: #fff;
        }
        .kartu-qr-label {
            font-size: 11px;
            color: #8a9aaa;
            font-weight: 500;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* Info pegawai di bawah QR */
        .kartu-info {
            padding: 20px 24px 24px;
        }
        .kartu-nama {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 6px;
        }
        .kartu-detail {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
        }
        .kartu-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }
        .kartu-row-label {
            color: #8a9aaa;
            font-weight: 500;
            width: 90px;
            flex-shrink: 0;
        }
        .kartu-row-val {
            color: var(--navy);
            font-weight: 600;
        }
        .kartu-nip {
            background: var(--navy);
            color: var(--gold);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.04em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Petunjuk */
        .petunjuk {
            width: 100%;
            max-width: 360px;
            margin-top: 20px;
            background: #fff;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }
        .petunjuk-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .petunjuk ol {
            padding-left: 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .petunjuk li {
            font-size: 13px;
            color: #5a7090;
            line-height: 1.5;
        }
        .petunjuk-warning {
            margin-top: 14px;
            background: #fef3dc;
            border: 1px solid #f0d080;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 12px;
            color: #8a5a00;
            font-weight: 600;
        }

        /* Print */
        @media print {
            body { background: #fff; padding: 0; }
            .controls, .petunjuk { display: none; }
            .kartu {
                box-shadow: none;
                border: 1px solid #ccc;
                max-width: 100%;
                border-radius: 0;
            }
            .kartu-qr img { width: 220px; height: 220px; }
            @page { margin: 8mm; size: A5 portrait; }
        }

        /* Mobile responsif */
        @media (max-width: 400px) {
            .kartu { border-radius: 14px; }
            .kartu-qr img { width: 170px; height: 170px; }
            .kartu-nama { font-size: 17px; }
        }
    </style>
</head>
<body>

<div class="controls">
    <a href="{{ route('pegawai.index') }}" class="btn-back">
        Kembali
    </a>
    <button class="btn-print" onclick="window.print()">
        🖨️ Cetak Kartu
    </button>
</div>

<p style="font-size:12px;color:#888;margin-bottom:16px;font-weight:500;">
    Preview ID Card — {{ $pegawai->nama }}
</p>

{{-- Kartu utama --}}
<div class="kartu">

    {{-- Header --}}
    <div class="kartu-header">
        <div>
            <p class="kartu-instansi">Kartu Identitas</p>
            <p class="kartu-judul">SIAAP</p>
        </div>
        <div class="kartu-badge">ID Card</div>
    </div>

    {{-- QR Code besar --}}
    <div class="kartu-qr">
        <p class="kartu-qr-label">Scan untuk Absensi</p>
        <img src="{{ asset($pegawai->qr_code) }}" alt="QR Code {{ $pegawai->nama }}">
        <p class="kartu-qr-label">Tunjukkan QR ini kepada admin</p>
    </div>

    {{-- Info pegawai --}}
    <div class="kartu-info">
        <p class="kartu-nama">{{ $pegawai->nama }}</p>
        <div class="kartu-detail">
            <div class="kartu-row">
                <span class="kartu-row-label">Jabatan</span>
                <span class="kartu-row-val">{{ $pegawai->jabatan }}</span>
            </div>
            <div class="kartu-row">
                <span class="kartu-row-label">Departemen</span>
                <span class="kartu-row-val">{{ $pegawai->departemen }}</span>
            </div>
        </div>
        <div class="kartu-nip">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            NIP: {{ $pegawai->nip }}
        </div>
    </div>

</div>

{{-- Petunjuk --}}
<div class="petunjuk">
    <p class="petunjuk-title">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--navy)" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Cara Penggunaan
    </p>
    <ol>
        <li>Laminating atau simpan kartu ini dengan baik</li>
        <li>Tunjukkan QR kepada admin saat apel pagi / sore</li>
        <li>Admin scan → sistem mencatat kehadiran otomatis</li>
    </ol>
    <div class="petunjuk-warning">
        ⚠️ Jangan rusak, basahi, atau fotokan QR kepada orang lain
    </div>
</div>

</body>
</html>