<style>
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #EEF1F8;
    display: flex;
    min-height: 100vh;
    color: #1a1a2e;
  }

  /* ── SIDEBAR ── */
  .sidebar {
    width: 240px;
    min-height: 100vh;
    background: #fff;
    border-right: 1px solid #E8EAF0;
    display: flex;
    flex-direction: column;
    padding: 0 0 24px;
    flex-shrink: 0;
    position: fixed;
    top: 0; left: 0; bottom: 0;
  }
  .sidebar-brand {
    padding: 24px 20px 20px;
    border-bottom: 1px solid #F0F1F5;
  }
  .sidebar-brand-top {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .brand-icon {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, #B8860B, #8B6914);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
  }
  .brand-name { font-size: 15px; font-weight: 800; color: #1a1a2e; line-height: 1.1; }
  .brand-sub  { font-size: 10px; font-weight: 600; letter-spacing: 1.2px; color: #8B95A8; text-transform: uppercase; }

  .sidebar-nav {
    flex: 1;
    padding: 16px 12px;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    font-size: 13.5px; font-weight: 500;
    color: #6B7280;
    text-decoration: none;
    transition: all 0.15s;
  }
  .nav-item:hover  { background: #F5F6FA; color: #1a1a2e; }
  .nav-item.active { background: #FFF8E7; color: #8B6914; font-weight: 700; }

  .sidebar-bottom { padding: 12px 12px 0; }
  .btn-new {
    width: 100%; padding: 11px;
    background: linear-gradient(135deg, #8B6914, #B8860B);
    color: #fff; border: none; border-radius: 12px;
    font-size: 13.5px; font-weight: 700;
    font-family: inherit; cursor: pointer;
    box-shadow: 0 4px 14px rgba(139,105,20,0.35);
    transition: opacity 0.15s;
  }
  .btn-new:hover { opacity: 0.9; }

  .sidebar-links {
    padding: 16px 12px 0;
    display: flex; flex-direction: column; gap: 4px;
  }
  .sidebar-link {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    font-size: 13.5px; font-weight: 500;
    color: #6B7280;
    text-decoration: none;
    transition: all 0.15s;
  }
  .sidebar-link:hover { background: #F5F6FA; color: #1a1a2e; }

  /* ── MAIN ── */
  .main {
    margin-left: 240px;
    flex: 1;
    padding: 32px 40px;
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  .breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #8B95A8; }
  .breadcrumb a { color: #8B95A8; text-decoration: none; }
  .breadcrumb a:hover { color: #1a1a2e; }
  .breadcrumb-sep { color: #C5CAD5; }
  .breadcrumb-current { color: #B8860B; font-weight: 600; }

  .page-header { display: flex; align-items: flex-start; justify-content: space-between; }
  .page-title  { font-size: 26px; font-weight: 800; color: #1a1a2e; line-height: 1.2; }
  .page-sub    { font-size: 13.5px; color: #8B95A8; margin-top: 4px; }

  .outlet-badge {
    display: flex; align-items: center; gap: 8px;
    padding: 9px 16px;
    background: #fff;
    border: 1px solid #E8EAF0;
    border-radius: 50px;
    font-size: 13px; font-weight: 600; color: #1a1a2e;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
  }

  /* ── SCANNER LAYOUT ── */
  .scan-grid {
    display: grid;
    grid-template-columns: 420px 1fr;
    gap: 24px;
    align-items: start;
  }

  .scanner-card,
  .result-card {
    background: #fff;
    border: 1px solid #E8EAF0;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
  }

  .card-title {
    font-size: 17px;
    font-weight: 800;
    color: #1a1a2e;
    margin-bottom: 6px;
  }

  .card-sub {
    font-size: 13px;
    color: #8B95A8;
    line-height: 1.6;
    margin-bottom: 20px;
  }

  #reader {
    width: 100%;
    overflow: hidden;
    border-radius: 16px;
    border: 2px dashed #D5C5A0;
    background: #FDFBF5;
    padding: 12px;
  }

  #reader video {
    border-radius: 12px;
  }

  .scan-actions {
    display: flex;
    gap: 12px;
    margin-top: 18px;
  }

  .btn-scan,
  .btn-reset {
    padding: 11px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: all 0.15s;
  }

  .btn-scan {
    background: linear-gradient(135deg, #8B6914, #B8860B);
    color: #fff;
    border: none;
    box-shadow: 0 4px 14px rgba(139,105,20,0.28);
  }

  .btn-reset {
    background: #fff;
    color: #374151;
    border: 1.5px solid #D1D5DB;
  }

  .btn-scan:hover,
  .btn-reset:hover {
    opacity: 0.9;
    transform: translateY(-1px);
  }

  .status-box {
    margin-top: 18px;
    padding: 12px 14px;
    border-radius: 12px;
    background: #F9FAFB;
    border: 1px solid #E8EAF0;
    font-size: 13px;
    color: #6B7280;
    line-height: 1.5;
  }

  .result-empty {
    height: 280px;
    border: 2px dashed #E8EAF0;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #8B95A8;
    text-align: center;
    gap: 8px;
    background: #F9FAFB;
  }

  .result-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #FFF8E7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
  }

  .result-success {
    display: none;
  }

  .success-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #ECFDF3;
    color: #027A48;
    border: 1px solid #A6F4C5;
    padding: 7px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 16px;
  }

  .order-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
  }

  .info-box {
    background: #F9FAFB;
    border: 1px solid #E8EAF0;
    border-radius: 12px;
    padding: 12px;
  }

  .info-label {
    font-size: 11px;
    font-weight: 800;
    color: #8B95A8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
  }

  .info-value {
    font-size: 14px;
    font-weight: 800;
    color: #1a1a2e;
  }

  .status-paid {
    color: #027A48;
  }

  .status-unpaid {
    color: #B42318;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid #E8EAF0;
    border-radius: 12px;
    overflow: hidden;
  }

  thead {
    background: #F9FAFB;
  }

  th {
    text-align: left;
    padding: 12px 14px;
    font-size: 12px;
    color: #6B7280;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  td {
    padding: 14px;
    border-top: 1px solid #E8EAF0;
    font-size: 13.5px;
    color: #1a1a2e;
  }

  .error-box {
    display: none;
    background: #FEF3F2;
    border: 1px solid #FECDCA;
    color: #B42318;
    border-radius: 12px;
    padding: 14px;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.5;
  }

  @media (max-width: 980px) {
    .scan-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-top">
      <div class="brand-icon">🧑🏻‍🍳</div>
      <div>
        <div class="brand-name">Vendor Portal</div>
        <div class="brand-sub">Kitchen Operations</div>
      </div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <a class="nav-item" href="/vendor/dashboard">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
        <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
      </svg>
      Dashboard
    </a>

    <a class="nav-item" href="/vendor/menu">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/>
      </svg>
      Menu Management
    </a>

    <a class="nav-item" href="/vendor/pesanan">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
      </svg>
      Order History
    </a>

    <a class="nav-item active" href="/vendor/scan">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <rect x="3" y="3" width="7" height="7"/>
        <rect x="14" y="3" width="7" height="7"/>
        <rect x="3" y="14" width="7" height="7"/>
        <path d="M14 14h2v2h-2zM18 14h3M14 18h3M19 19h2"/>
      </svg>
      Scan QR
    </a>
  </nav>

  <div class="sidebar-bottom">
    <a href="/vendor/menu/tambah"><button class="btn-new">New Listing</button></a>
  </div>

  <div class="sidebar-links">
    <a class="sidebar-link" href="#">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="3"/>
        <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/>
      </svg>
      Settings
    </a>

    <a class="sidebar-link" href="#">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/>
        <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01"/>
      </svg>
      Help
    </a>

    <a class="sidebar-link" href="/vendor/logout">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
      </svg>
      Logout
    </a>
  </div>
</div>

<main class="main">
  <nav class="breadcrumb">
    <a href="/vendor/menu">Vendor Portal</a>
    <span class="breadcrumb-sep">›</span>
    <span class="breadcrumb-current">Scan QR Pesanan</span>
  </nav>

  <div class="page-header">
    <div>
      <div class="page-title">Scan QR Pesanan</div>
      <div class="page-sub">Scan QR customer untuk melihat menu pesanan dan status pembayaran.</div>
    </div>

    <div class="outlet-badge">
      <svg width="15" height="15" fill="none" stroke="#B8860B" stroke-width="2" viewBox="0 0 24 24">
        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
        <polyline points="9 22 9 12 15 12 15 22"/>
      </svg>
      Vendor Scanner
    </div>
  </div>

  <div class="scan-grid">
    <section class="scanner-card">
      <div class="card-title">QR Code Reader</div>
      <div class="card-sub">
        Arahkan kamera ke QR Code customer. Setelah QR terbaca, sistem akan mengeluarkan beep, menghentikan scanner, lalu menampilkan detail pesanan.
      </div>

      <div id="reader"></div>

      <div class="scan-actions">
        <button class="btn-scan" type="button" onclick="startScanner()">Mulai Scan</button>
        <button class="btn-reset" type="button" onclick="restartScanner()">Scan Ulang</button>
      </div>

      <div class="status-box" id="scanStatus">
        Status: scanner belum aktif.
      </div>
    </section>

    <section class="result-card">
      <div class="card-title">Hasil Verifikasi</div>
      <div class="card-sub">
        Detail pesanan akan muncul setelah QR Code customer berhasil terbaca.
      </div>

      <div class="error-box" id="errorBox"></div>

      <div class="result-empty" id="emptyResult">
        <div class="result-icon">📷</div>
        <strong>Belum ada QR terbaca</strong>
        <span>Silakan mulai scan untuk melihat detail pesanan.</span>
      </div>

      <div class="result-success" id="successResult">
        <div class="success-badge">● QR berhasil diverifikasi</div>

        <div class="order-info">
          <div class="info-box">
            <div class="info-label">ID Pesanan</div>
            <div class="info-value" id="resultId">-</div>
          </div>

          <div class="info-box">
            <div class="info-label">Customer</div>
            <div class="info-value" id="resultNama">-</div>
          </div>

          <div class="info-box">
            <div class="info-label">Status Bayar</div>
            <div class="info-value" id="resultStatus">-</div>
          </div>
        </div>

        <table>
          <thead>
            <tr>
              <th>Menu</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody id="resultItems"></tbody>
        </table>
      </div>
    </section>
  </div>
</main>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
  let html5QrCode = null;
  let isScanning = false;

  const csrfToken = '{{ csrf_token() }}';
  const scanStatus = document.getElementById('scanStatus');
  const emptyResult = document.getElementById('emptyResult');
  const successResult = document.getElementById('successResult');
  const errorBox = document.getElementById('errorBox');

  function playBeep() {
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();

    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);

    oscillator.frequency.value = 900;
    oscillator.type = 'sine';

    gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.001, audioContext.currentTime + 0.15);

    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.15);
  }

  function startScanner() {
    if (isScanning) return;

    errorBox.style.display = 'none';
    errorBox.innerHTML = '';
    scanStatus.innerHTML = 'Status: membuka kamera...';

    html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
      { facingMode: "environment" },
      {
        fps: 10,
        qrbox: { width: 250, height: 250 }
      },
      onScanSuccess
    ).then(() => {
      isScanning = true;
      scanStatus.innerHTML = 'Status: scanner aktif. Arahkan kamera ke QR customer.';
    }).catch(err => {
      scanStatus.innerHTML = 'Status: gagal membuka kamera.';
      showError('Kamera gagal dibuka. Pastikan permission kamera sudah diizinkan.');
      console.error(err);
    });
  }

  function onScanSuccess(decodedText) {
    playBeep();

    scanStatus.innerHTML = 'Status: QR terbaca. Scanner dihentikan...';

    html5QrCode.stop().then(() => {
      isScanning = false;
      scanStatus.innerHTML = 'Status: scanner berhenti. Mengambil detail pesanan...';

      fetch('/vendor/scan-result', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
          qr_text: decodedText
        })
      })
      .then(response => response.json())
      .then(data => {
        showResult(data);
      })
      .catch(error => {
        showError('Gagal mengambil data pesanan.');
        console.error(error);
      });
    });
  }

  function showResult(data) {
    if (!data.success) {
      showError(data.message || 'QR tidak valid.');
      return;
    }

    errorBox.style.display = 'none';
    emptyResult.style.display = 'none';
    successResult.style.display = 'block';

    document.getElementById('resultId').innerText = '#' + data.idpesanan;
    document.getElementById('resultNama').innerText = data.nama;

    const statusEl = document.getElementById('resultStatus');
    statusEl.innerText = data.status_bayar;
    statusEl.className = 'info-value ' + (data.status_bayar === 'Lunas' ? 'status-paid' : 'status-unpaid');

    let rows = '';

    data.items.forEach(item => {
      rows += `
        <tr>
          <td>${item.nama_menu}</td>
          <td>${item.jumlah}</td>
          <td>Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
        </tr>
      `;
    });

    document.getElementById('resultItems').innerHTML = rows;
    scanStatus.innerHTML = 'Status: detail pesanan berhasil ditampilkan.';
  }

  function showError(message) {
    emptyResult.style.display = 'none';
    successResult.style.display = 'none';
    errorBox.style.display = 'block';
    errorBox.innerHTML = message;
  }

  function restartScanner() {
    if (html5QrCode && isScanning) {
      html5QrCode.stop().then(() => {
        isScanning = false;
        startScanner();
      });
    } else {
      startScanner();
    }
  }
</script>