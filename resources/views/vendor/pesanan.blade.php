<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html {
    min-height: 100%;
    background: #F9FAFB;
    display: flex;
    justify-content: center;
    padding: 0;
  }

  body {
    font-family: 'Inter', -apple-system, sans-serif;
    color: #101828;
    width: 100%;
    max-width: 960px;
    padding: 40px 32px;
    display: flex;
    flex-direction: column;
    gap: 0;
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

  /* ── Page header ── */
  h1 {
    font-size: 24px;
    font-weight: 700;
    color: #101828;
    margin-bottom: 4px;
    text-align: left;
    text-shadow: none;
  }

  .page-subtitle {
    font-size: 14px;
    color: #667085;
    margin-bottom: 24px;
  }

  /* ── Outer table card ── */
  .order-table {
    background: #fff;
    border: 1px solid #EAECF0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(16,24,40,0.06);
  }

  /* ── Table header row ── */
  .order-table .table-header {
    display: grid;
    grid-template-columns: 160px 1fr 100px 1fr 120px;
    padding: 12px 24px;
    background: #F9FAFB;
    border-bottom: 1px solid #EAECF0;
  }

  .order-table .table-header span {
    font-size: 12px;
    font-weight: 600;
    color: #667085;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  /* ── Each order row ── */
  div[style*="border:1px solid #ccc"] {
    all: unset !important;
    display: grid !important;
    grid-template-columns: 160px 1fr 100px 1fr 120px !important;
    align-items: center !important;
    padding: 18px 24px !important;
    border: none !important;
    border-bottom: 1px solid #EAECF0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    background: #fff !important;
    transition: background 0.15s;
  }

  div[style*="border:1px solid #ccc"]:last-child {
    border-bottom: none !important;
  }

  div[style*="border:1px solid #ccc"]:hover {
    background: #F9FAFB !important;
  }

  /* ── Each p tag = one cell ── */
  div[style*="border:1px solid #ccc"] p {
    all: unset !important;
    font-size: 14px !important;
    color: #101828 !important;
    display: block !important;
    border: none !important;
    padding: 0 !important;
    margin: 0 !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Label (b tag) → hidden, value is shown as full cell */
  div[style*="border:1px solid #ccc"] p b {
    display: none !important;
  }

  /* ID cell — muted */
  div[style*="border:1px solid #ccc"] p:nth-child(1) {
    color: #667085 !important;
    font-size: 13px !important;
  }

  /* Name cell — bold */
  div[style*="border:1px solid #ccc"] p:nth-child(2) {
    font-weight: 600 !important;
  }

  /* Table number cell — badge */
  div[style*="border:1px solid #ccc"] p:nth-child(3)::after {
    content: '';
  }

  div[style*="border:1px solid #ccc"] p:nth-child(3) {
    display: flex !important;
    align-items: center;
  }

  div[style*="border:1px solid #ccc"] p:nth-child(3) span,
  div[style*="border:1px solid #ccc"] p:nth-child(3) {
    background: #EEF4FF;
    color: #3538CD;
    font-size: 12px !important;
    font-weight: 600 !important;
    padding: 2px 10px;
    border-radius: 6px;
    display: inline-block;
    width: fit-content;
  }

  /* Subtotal cell — price style */
  div[style*="border:1px solid #ccc"] p:nth-child(5) {
    font-weight: 600 !important;
    color: #101828 !important;
  }

  /* ── Pagination Laravel ── */
.pagination-wrapper {
  padding: 14px 24px;
  border-top: 1px solid #EAECF0;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 8px;
  font-size: 13px;
  color: #667085;
}

/* "Showing X to Y of Z results" */
.pagination-wrapper p {
  margin: 0;
  font-size: 13px;
  color: #667085;
}

/* Nav container */
.pagination-wrapper nav { display: flex; align-items: center; gap: 4px; }

/* Semua tombol/link pagination */
.pagination-wrapper span,
.pagination-wrapper a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 32px;
  height: 32px;
  padding: 0 6px;
  border-radius: 6px;
  border: 1px solid #EAECF0;
  background: #fff;
  font-size: 13px;
  color: #667085;
  text-decoration: none;
  transition: all 0.15s;
  font-family: inherit;
}

/* Hover */
.pagination-wrapper a:hover {
  background: #F9FAFB;
  color: #101828;
  border-color: #D0D5DD;
}

/* Halaman aktif */
.pagination-wrapper span[aria-current="page"] span,
.pagination-wrapper .page-item.active .page-link {
  background: #B8860B;
  border-color: #B8860B;
  color: #fff;
  font-weight: 600;
}

/* Disabled (prev/next nonaktif) */
.pagination-wrapper span[aria-disabled="true"],
.pagination-wrapper .page-item.disabled .page-link {
  opacity: 0.4;
  cursor: not-allowed;
  pointer-events: none;
}

/* Hilangkan SVG arrow bawaan Laravel kalau ada */
.pagination-wrapper svg { display: none; }

/* « Previous / Next » — ganti teks arrow */
.pagination-wrapper [rel="prev"]::before { content: '‹ '; }
.pagination-wrapper [rel="next"]::after  { content: ' ›'; }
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
    <a class="nav-item active" href="/vendor/pesanan">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
      </svg>
      Order History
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

{{-- Page heading --}}
<h1>Order History</h1>
<p class="page-subtitle">Review past completed (Lunas) transactions.</p>

<div class="order-table">

  {{-- Table header --}}
  <div class="table-header">
    <span>ID Pesanan</span>
    <span>Nama</span>
    <span>Menu</span>
    <span>Jumlah</span>
    <span>Subtotal</span>
  </div>

  {{-- Rows --}}
  @foreach($pesanan as $p)
    <div style="border:1px solid #ccc; padding:10px; margin:10px;">
      <p><b>ID:</b> {{ $p->idpesanan }}</p>
      <p><b>Nama:</b> {{ $p->nama }}</p>
      <p><b>Menu:</b> {{ $p->nama_menu }}</p>
      <p><b>Jumlah:</b> {{ $p->jumlah }}</p>
      <p><b>Subtotal:</b> Rp {{ number_format($p->subtotal, 0, ',', '.') }}</p>
    </div>
  @endforeach

  {{-- Pagination --}}
 <div class="pagination-wrapper">
    {{ $pesanan->links() }}
</div>

</div>