<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran Berhasil</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --gold: #B8860B;
      --gold-light: #F5A623;
      --gold-pale: #FFF8E7;
      --green: #12B76A;
      --green-pale: #ECFDF3;
      --gray-50: #F9FAFB;
      --gray-100: #F2F4F7;
      --gray-200: #EAECF0;
      --gray-400: #98A2B3;
      --gray-600: #475467;
      --gray-900: #101828;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      background: var(--gray-50);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background-image:
        radial-gradient(ellipse at 20% 50%, rgba(184,134,11,0.06) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(18,183,106,0.05) 0%, transparent 50%);
    }

    .receipt {
      background: #fff;
      width: 100%;
      max-width: 420px;
      border-radius: 24px;
      box-shadow:
        0 0 0 1px rgba(0,0,0,0.05),
        0 8px 40px rgba(0,0,0,0.08),
        0 2px 8px rgba(0,0,0,0.04);
      overflow: hidden;
      animation: slideUp 0.5s cubic-bezier(0.16,1,0.3,1) both;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(24px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0)   scale(1); }
    }

    /* ── TOP HEADER ── */
    .receipt-header {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213E 100%);
      padding: 28px 32px 24px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .receipt-header::before {
      content: '';
      position: absolute;
      top: -40px; right: -40px;
      width: 160px; height: 160px;
      border-radius: 50%;
      background: rgba(184,134,11,0.12);
    }

    .receipt-header::after {
      content: '';
      position: absolute;
      bottom: -60px; left: -30px;
      width: 180px; height: 180px;
      border-radius: 50%;
      background: rgba(18,183,106,0.07);
    }

    .brand-row {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-bottom: 20px;
      position: relative; z-index: 1;
    }

    .brand-dot {
      width: 28px; height: 28px;
      background: linear-gradient(135deg, var(--gold-light), var(--gold));
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 14px;
    }

    .brand-label {
      font-size: 12px;
      font-weight: 700;
      color: rgba(255,255,255,0.6);
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }

    .status-badge {
      position: relative; z-index: 1;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: var(--green-pale);
      border: 1px solid rgba(18,183,106,0.3);
      border-radius: 50px;
      padding: 6px 16px;
      margin-bottom: 12px;
    }

    .status-dot {
      width: 7px; height: 7px;
      border-radius: 50%;
      background: var(--green);
      box-shadow: 0 0 0 3px rgba(18,183,106,0.25);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { box-shadow: 0 0 0 3px rgba(18,183,106,0.25); }
      50%       { box-shadow: 0 0 0 6px rgba(18,183,106,0.1); }
    }

    .status-text {
      font-size: 12px;
      font-weight: 700;
      color: var(--green);
      letter-spacing: 0.3px;
    }

    .header-title {
      position: relative; z-index: 1;
      font-size: 22px;
      font-weight: 800;
      color: #fff;
      line-height: 1.2;
    }

    .header-sub {
      position: relative; z-index: 1;
      font-size: 13px;
      color: rgba(255,255,255,0.45);
      margin-top: 4px;
    }

    /* ── SERRATED EDGE ── */
    .tear {
      height: 20px;
      background: var(--gray-50);
      position: relative;
    }
    .tear::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 20px;
      background: radial-gradient(circle at 10px 0, var(--gray-50) 10px, #fff 10px) repeat-x;
      background-size: 20px 20px;
    }

    /* ── BODY ── */
    .receipt-body {
      padding: 8px 32px 28px;
    }

    /* ID Row */
    .id-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--gold-pale);
      border: 1px solid rgba(184,134,11,0.2);
      border-radius: 12px;
      padding: 14px 18px;
      margin-bottom: 24px;
    }

    .id-label {
      font-size: 11px;
      font-weight: 700;
      color: var(--gold);
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .id-value {
      font-size: 20px;
      font-weight: 800;
      color: var(--gold);
      font-variant-numeric: tabular-nums;
    }

    /* QR Section */
    .qr-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      margin-bottom: 24px;
    }

    .qr-label {
      font-size: 11px;
      font-weight: 700;
      color: var(--gray-400);
      text-transform: uppercase;
      letter-spacing: 1.2px;
    }

    .qr-frame {
      background: #fff;
      border: 2px solid var(--gray-200);
      border-radius: 16px;
      padding: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
      position: relative;
    }

    /* Corner accents */
    .qr-frame::before, .qr-frame::after {
      content: '';
      position: absolute;
      width: 20px; height: 20px;
      border-color: var(--gold);
      border-style: solid;
    }
    .qr-frame::before {
      top: 6px; left: 6px;
      border-width: 2px 0 0 2px;
      border-radius: 4px 0 0 0;
    }
    .qr-frame::after {
      bottom: 6px; right: 6px;
      border-width: 0 2px 2px 0;
      border-radius: 0 0 4px 0;
    }

    .qr-frame svg { display: block; border-radius: 4px; }

    .qr-hint {
      font-size: 12px;
      color: var(--gray-400);
      text-align: center;
      line-height: 1.5;
    }

    /* Divider dashed */
    .divider {
      border: none;
      border-top: 1.5px dashed var(--gray-200);
      margin: 0 0 20px;
    }

    /* Footer info */
    .info-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12px;
      color: var(--gray-400);
      margin-bottom: 8px;
    }

    .info-row strong {
      color: var(--gray-600);
      font-weight: 600;
    }

    /* Action button */
    .btn-done {
      display: block;
      width: 100%;
      margin-top: 20px;
      padding: 14px;
      background: linear-gradient(135deg, #1a1a2e, #16213E);
      color: #fff;
      border: none;
      border-radius: 14px;
      font-size: 14px;
      font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      text-decoration: none;
      text-align: center;
      letter-spacing: 0.3px;
      transition: opacity 0.15s, transform 0.15s;
      box-shadow: 0 4px 16px rgba(16,24,40,0.2);
    }

    .btn-done:hover { opacity: 0.9; transform: translateY(-1px); }
    .btn-done:active { transform: scale(0.98); }
  </style>
</head>
<body>

<div class="receipt">

  {{-- Header --}}
  <div class="receipt-header">
    <div class="brand-row">
      <div class="brand-dot">🍱</div>
      <span class="brand-label">Culinary Kiosk</span>
    </div>

    <div class="status-badge">
      <div class="status-dot"></div>
      <span class="status-text">LUNAS</span>
    </div>

    <div class="header-title">Pembayaran Berhasil!</div>
    <div class="header-sub">Terima kasih, pesanan dikonfirmasi</div>
  </div>

  {{-- Serrated tear edge --}}
  <div class="tear"></div>

  {{-- Body --}}
  <div class="receipt-body">

    {{-- Order ID --}}
    <div class="id-row">
      <span class="id-label">No. Pesanan</span>
      <span class="id-value">#{{ str_pad($idpesanan, 4, '0', STR_PAD_LEFT) }}</span>
    </div>

    {{-- QR Code --}}
    <div class="qr-section">
      <span class="qr-label">Scan untuk verifikasi</span>
      <div class="qr-frame">
        {!! QrCode::size(200)->generate(json_encode(['idpesanan' => $idpesanan])) !!}
      </div>
      <span class="qr-hint">Tunjukkan QR ini kepada kasir<br>untuk konfirmasi pengambilan</span>
    </div>

    <hr class="divider">

    {{-- Info rows --}}
    <div class="info-row">
      <span>Status</span>
      <strong style="color:#12B76A;">✓ Lunas</strong>
    </div>
    <div class="info-row">
      <span>Tanggal</span>
      <strong>{{ now()->format('d M Y, H:i') }}</strong>
    </div>
    <div class="info-row">
      <span>Metode</span>
      <strong>Online Payment</strong>
    </div>

    {{-- CTA --}}
    <a href="/" class="btn-done">Kembali ke Beranda</a>

  </div>
</div>

</body>
</html>