@extends('layouts.app')
@section('title','Scan Absensi')
@section('page-title','Scan Absensi')
@section('page-subtitle','Arahkan kamera ke QR code pegawai')

@section('content')

<div id="scan-wrapper">

    {{-- Kamera --}}
    <div class="card" id="camera-card">
        <div class="card-header" style="display:flex;align-items:center;gap:10px;">
            <div style="width:10px;height:10px;background:#4ade80;border-radius:50%;animation:pulse 1.5s ease infinite;flex-shrink:0;"></div>
            <div>
                <p style="font-family:'Playfair Display',serif;font-size:16px;">Kamera Aktif</p>
                <p style="font-size:12px;color:rgba(255,255,255,0.5);" id="status-apel">Mengecek jadwal apel…</p>
            </div>
        </div>

        <div style="position:relative;background:#000;aspect-ratio:4/3;overflow:hidden;">
            <video id="video" style="width:100%;height:100%;object-fit:cover;" autoplay playsinline></video>
            <canvas id="canvas" style="display:none;"></canvas>

            {{-- Bingkai scan --}}
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;">
                <div style="position:relative;width:200px;height:200px;">
                    <div style="position:absolute;top:0;left:0;width:30px;height:30px;border-top:3px solid var(--gold);border-left:3px solid var(--gold);border-radius:4px 0 0 0;"></div>
                    <div style="position:absolute;top:0;right:0;width:30px;height:30px;border-top:3px solid var(--gold);border-right:3px solid var(--gold);border-radius:0 4px 0 0;"></div>
                    <div style="position:absolute;bottom:0;left:0;width:30px;height:30px;border-bottom:3px solid var(--gold);border-left:3px solid var(--gold);border-radius:0 0 0 4px;"></div>
                    <div style="position:absolute;bottom:0;right:0;width:30px;height:30px;border-bottom:3px solid var(--gold);border-right:3px solid var(--gold);border-radius:0 0 4px 0;"></div>
                    <div id="garis" style="position:absolute;left:8px;right:8px;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent);animation:scan 2s ease-in-out infinite;top:0;"></div>
                </div>
            </div>

            <div id="no-cam" style="display:none;position:absolute;inset:0;background:var(--navy);color:#fff;flex-direction:column;align-items:center;justify-content:center;gap:12px;">
                <p style="font-size:14px;color:rgba(255,255,255,0.6);">Kamera tidak tersedia</p>
                <button onclick="mulaiKamera()" style="background:var(--gold);color:var(--navy);border:none;border-radius:8px;padding:8px 18px;font-size:13px;font-weight:600;cursor:pointer;">Coba Lagi</button>
            </div>
        </div>

        <div style="padding:12px 16px;border-top:1px solid var(--cream-dark);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <p style="font-size:13px;color:var(--text-muted);">Scan otomatis — tidak perlu klik</p>
            <button onclick="mulaiKamera()" class="btn-outline" style="font-size:12px;padding:6px 14px;">↻ Reset Kamera</button>
        </div>
    </div>

    {{-- Panel kanan --}}
    <div id="side-panel">

        {{-- Hasil scan --}}
        <div id="result-box" style="background:#fff;border:1px solid var(--cream-dark);border-radius:14px;padding:20px;text-align:center;min-height:120px;display:flex;align-items:center;justify-content:center;">
            <div id="idle">
                <p style="font-size:28px;margin-bottom:8px;">📷</p>
                <p style="font-size:14px;color:var(--text-muted);font-weight:500;">Menunggu scan QR…</p>
            </div>
            <div id="result-isi" style="display:none;width:100%;">
                <div id="r-icon" style="font-size:32px;margin-bottom:8px;"></div>
                <p id="r-nama" style="font-family:'Playfair Display',serif;font-size:17px;color:var(--navy);margin-bottom:4px;"></p>
                <p id="r-status" style="font-size:13px;font-weight:500;margin-bottom:8px;"></p>
                <p id="r-jam" style="font-size:28px;font-weight:700;color:var(--navy);font-variant-numeric:tabular-nums;"></p>
            </div>
        </div>

        {{-- Jadwal --}}
        <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:14px;padding:16px 18px;">
            <p style="font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:12px;">Jadwal Apel</p>
            <div style="display:flex;flex-direction:column;gap:7px;">
                <div style="display:flex;justify-content:space-between;align-items:center;background:var(--cream);padding:9px 12px;border-radius:8px;">
                    <div>
                        <p style="font-size:13px;font-weight:600;">⛅ Apel Pagi</p>
                        <p style="font-size:11px;color:var(--text-muted);margin-top:1px;">Senin – Sabtu</p>
                    </div>
                    <span style="font-size:13px;font-weight:700;color:var(--navy);">08.00 – 08.30</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;background:var(--cream);padding:9px 12px;border-radius:8px;">
                    <div>
                        <p style="font-size:13px;font-weight:600;">🌇 Apel Sore</p>
                        <p style="font-size:11px;color:var(--text-muted);margin-top:1px;">Senin – Kamis</p>
                    </div>
                    <span style="font-size:13px;font-weight:700;color:var(--navy);">15.00 – 15.30</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;background:var(--cream);padding:9px 12px;border-radius:8px;">
                    <div>
                        <p style="font-size:13px;font-weight:600;">🕌 Apel Siang</p>
                        <p style="font-size:11px;color:var(--text-muted);margin-top:1px;">Jumat</p>
                    </div>
                    <span style="font-size:13px;font-weight:700;color:var(--navy);">13.30 – 14.00</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;background:var(--cream);padding:9px 12px;border-radius:8px;">
                    <div>
                        <p style="font-size:13px;font-weight:600;">🌤️ Apel Siang</p>
                        <p style="font-size:11px;color:var(--text-muted);margin-top:1px;">Sabtu</p>
                    </div>
                    <span style="font-size:13px;font-weight:700;color:var(--navy);">13.00 – 13.30</span>
                </div>
            </div>
        </div>

        {{-- Log --}}
        <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:14px;overflow:hidden;">
            <div style="padding:12px 16px;border-bottom:1px solid var(--cream-dark);display:flex;justify-content:space-between;align-items:center;">
                <p style="font-size:13px;font-weight:600;color:var(--navy);">Log Scan Hari Ini</p>
                <span id="log-count" style="background:var(--navy);color:var(--gold);font-size:11px;font-weight:700;padding:2px 9px;border-radius:20px;">0</span>
            </div>
            <div id="log-list" style="max-height:200px;overflow-y:auto;padding:6px 0;">
                <div id="log-empty" style="text-align:center;padding:16px;font-size:13px;color:var(--text-muted);">Belum ada scan</div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }
@keyframes scan  { 0%{top:8px} 50%{top:calc(100% - 10px)} 100%{top:8px} }
@keyframes fadeIn{ from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:translateY(0)} }
.log-item { animation: fadeIn 0.3s ease; }

/* Layout desktop: 2 kolom */
#scan-wrapper {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
    align-items: start;
}
#side-panel {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* Layout tablet: 1 kolom, side panel di bawah */
@media (max-width: 900px) {
    #scan-wrapper {
        grid-template-columns: 1fr;
    }
    #side-panel {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
}

/* Layout HP: 1 kolom penuh */
@media (max-width: 600px) {
    #side-panel {
        grid-template-columns: 1fr;
    }
    #result-box {
        min-height: 100px !important;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script>
let video, canvas, ctx, scanning = false, logCount = 0;
const csrf = document.querySelector('meta[name="csrf-token"]').content;

// Status apel
(function(){
    const now = new Date(), mnt = now.getHours()*60+now.getMinutes();
    const el  = document.getElementById('status-apel');
    const hari = now.getDay(); // 0=Minggu
    if      (mnt>=480&&mnt<=510)                        el.textContent='🟢 Apel Pagi Berlangsung';
    else if (mnt>=900&&mnt<=930&&hari>=1&&hari<=4)      el.textContent='🟢 Apel Sore Berlangsung';
    else if (mnt>=810&&mnt<=840&&hari===5)              el.textContent='🟢 Apel Siang Jumat Berlangsung';
    else if (mnt>=780&&mnt<=810&&hari===6)              el.textContent='🟢 Apel Siang Sabtu Berlangsung';
    else                                                 el.textContent='Di luar jam apel';
})();

function mulaiKamera(){
    video  = document.getElementById('video');
    canvas = document.getElementById('canvas');
    ctx    = canvas.getContext('2d');
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
        .then(stream => {
            document.getElementById('no-cam').style.display = 'none';
            video.srcObject = stream;
            video.play();
            scanning = true;
            requestAnimationFrame(scanFrame);
        })
        .catch(() => {
            document.getElementById('no-cam').style.display = 'flex';
        });
}

function scanFrame(){
    if (!scanning) return;
    if (video.readyState === video.HAVE_ENOUGH_DATA) {
        canvas.width  = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);
        const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const code    = jsQR(imgData.data, imgData.width, imgData.height);
        if (code) { scanning = false; prosesQR(code.data); return; }
    }
    requestAnimationFrame(scanFrame);
}

async function prosesQR(token){
    tampilLoading();
    try {
        const res  = await fetch('{{ route("absensi.proses") }}', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body:    JSON.stringify({ token })
        });
        const data = await res.json();
        tampilHasil(data);
        if (data.success) tambahLog(data);
    } catch(e) {
        tampilError('Gagal menghubungi server');
    }
    setTimeout(() => { scanning = true; requestAnimationFrame(scanFrame); }, 3500);
}

function tampilLoading(){
    document.getElementById('idle').style.display      = 'none';
    document.getElementById('result-isi').style.display = 'block';
    document.getElementById('r-icon').textContent      = '⏳';
    document.getElementById('r-nama').textContent      = 'Memproses...';
    document.getElementById('r-status').textContent    = '';
    document.getElementById('r-jam').textContent       = '';
    const b = document.getElementById('result-box');
    b.style.borderColor = 'var(--cream-dark)';
    b.style.background  = '#fff';
}

function tampilHasil(data){
    document.getElementById('idle').style.display      = 'none';
    document.getElementById('result-isi').style.display = 'block';
    const b = document.getElementById('result-box');
    if (data.success) {
        const hadir = data.status === 'hadir';
        document.getElementById('r-icon').textContent   = hadir ? '✅' : '⚠️';
        document.getElementById('r-nama').textContent   = data.nama;
        document.getElementById('r-status').textContent = hadir ? 'Hadir tepat waktu' : 'Terlambat';
        document.getElementById('r-status').style.color = hadir ? '#1a6b42' : '#8a5a00';
        document.getElementById('r-jam').textContent    = data.jam.substring(0, 5);
        b.style.borderColor = hadir ? '#a0dbb8' : '#f0c070';
        b.style.background  = hadir ? '#f0fdf6' : '#fffbf0';
    } else {
        document.getElementById('r-icon').textContent   = '❌';
        document.getElementById('r-nama').textContent   = data.message;
        document.getElementById('r-status').textContent = '';
        document.getElementById('r-jam').textContent    = '';
        b.style.borderColor = '#f0b0b0';
        b.style.background  = '#fef5f5';
    }
}

function tampilError(msg){
    document.getElementById('idle').style.display      = 'none';
    document.getElementById('result-isi').style.display = 'block';
    document.getElementById('r-icon').textContent      = '❌';
    document.getElementById('r-nama').textContent      = msg;
    document.getElementById('r-status').textContent    = '';
    document.getElementById('r-jam').textContent       = '';
}

function tambahLog(data){
    document.getElementById('log-empty').style.display = 'none';
    logCount++;
    document.getElementById('log-count').textContent = logCount;
    const hadir = data.status === 'hadir';
    const el    = document.createElement('div');
    el.className  = 'log-item';
    el.style.cssText = 'display:flex;align-items:center;gap:10px;padding:8px 14px;border-bottom:1px solid var(--cream);font-size:13px;';
    el.innerHTML = `
        <span style="width:8px;height:8px;border-radius:50%;background:${hadir?'#2e7d5e':'#c9a84c'};flex-shrink:0;"></span>
        <div style="flex:1;overflow:hidden;">
            <p style="font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${data.nama}</p>
        </div>
        <span style="font-weight:700;font-size:12px;color:var(--navy);flex-shrink:0;">${data.jam.substring(0,5)}</span>
        <span style="font-size:11px;padding:2px 8px;border-radius:20px;flex-shrink:0;background:${hadir?'#dcf5ea':'#fef3dc'};color:${hadir?'#1a6b42':'#8a5a00'};">
            ${hadir?'Hadir':'Terlambat'}
        </span>
    `;
    document.getElementById('log-list').insertBefore(el, document.getElementById('log-list').firstChild);
}

window.addEventListener('load', mulaiKamera);
</script>
@endpush