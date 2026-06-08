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

  /* ── FORM CARD ── */
  .form-card {
    background: #fff;
    border: 1px solid #E8EAF0;
    border-radius: 18px;
    padding: 32px;
    display: flex;
    gap: 32px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
  }

  /* Upload */
  .upload-section { width: 240px; flex-shrink: 0; display: flex; flex-direction: column; gap: 12px; }
  .upload-label   { font-size: 13px; font-weight: 700; color: #1a1a2e; }
  .upload-box {
    width: 100%; aspect-ratio: 1;
    border: 2px dashed #D5C5A0;
    border-radius: 14px;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;
    cursor: pointer;
    background: #FDFBF5;
    transition: all 0.15s;
  }
  .upload-box:hover { border-color: #B8860B; background: #FFF8E7; }
  .upload-icon {
    width: 52px; height: 52px;
    background: linear-gradient(135deg, #FFF3D0, #FFE8A0);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
  }
  .upload-text { font-size: 13px; font-weight: 600; color: #374151; }
  .upload-hint { font-size: 11px; color: #9CA3AF; text-align: center; line-height: 1.5; }
  .upload-tip {
    display: flex; align-items: center; gap: 8px;
    background: #F0FAF5;
    border: 1px solid #BBF0D5;
    border-radius: 10px;
    padding: 10px 12px;
  }
  .upload-tip-text { font-size: 11.5px; color: #065F46; font-weight: 500; line-height: 1.4; }

  /* Fields */
  .form-fields { flex: 1; display: flex; flex-direction: column; gap: 20px; }
  .field       { display: flex; flex-direction: column; gap: 6px; }
  .field-label { font-size: 12.5px; font-weight: 700; color: #374151; letter-spacing: 0.2px; }
  .field-input {
    padding: 11px 14px;
    border: 1px solid #D1D5DB;
    border-radius: 10px;
    font-size: 14px; font-family: inherit; color: #1a1a2e;
    background: #fff; outline: none; width: 100%;
    transition: border-color 0.15s, box-shadow 0.15s;
  }
  .field-input::placeholder { color: #B0B7C3; }
  .field-input:focus { border-color: #B8860B; box-shadow: 0 0 0 3px rgba(184,134,11,0.12); }

  .price-wrap {
    display: flex; align-items: center;
    border: 1px solid #D1D5DB;
    border-radius: 10px; overflow: hidden;
    background: #fff;
    transition: border-color 0.15s, box-shadow 0.15s;
  }
  .price-wrap:focus-within { border-color: #B8860B; box-shadow: 0 0 0 3px rgba(184,134,11,0.12); }
  .price-prefix {
    padding: 11px 12px 11px 14px;
    font-size: 13.5px; font-weight: 700; color: #6B7280;
    background: #F9FAFB; border-right: 1px solid #E5E7EB; white-space: nowrap;
  }
  .price-wrap input {
    border: none; outline: none;
    padding: 11px 14px;
    font-size: 14px; font-family: inherit; color: #1a1a2e;
    background: #fff; width: 100%;
  }

  /* Actions */
  .form-actions { display: flex; justify-content: flex-end; gap: 12px; }
  .btn-cancel {
    padding: 11px 28px;
    background: #fff; border: 1.5px solid #D1D5DB; border-radius: 10px;
    font-size: 14px; font-weight: 600; font-family: inherit; color: #374151;
    cursor: pointer; transition: all 0.15s;
  }
  .btn-cancel:hover { background: #F5F6FA; border-color: #9CA3AF; }
  .btn-save {
    padding: 11px 28px;
    background: linear-gradient(135deg, #8B6914, #B8860B);
    border: none; border-radius: 10px;
    font-size: 14px; font-weight: 700; font-family: inherit; color: #fff;
    cursor: pointer; box-shadow: 0 4px 14px rgba(139,105,20,0.35);
    transition: all 0.15s;
  }
  .btn-save:hover { opacity: 0.9; transform: translateY(-1px); }

  /* Flash */
  .alert-success {
    background: #ECFDF3; border: 1px solid #A6F4C5;
    border-radius: 10px; padding: 12px 16px;
    font-size: 13px; font-weight: 500; color: #027A48;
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
    <a class="nav-item active" href="/vendor/menu">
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
  </nav>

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
  <!-- Breadcrumb -->
  <nav class="breadcrumb">
    <a href="/vendor/menu">Menu Management</a>
    <span class="breadcrumb-sep">›</span>
    <span class="breadcrumb-current">Add Item</span>
  </nav>

  <!-- Header -->
  <div class="page-header">
    <div>
      <div class="page-title">Add New Menu Item</div>
      <div class="page-sub">Create a new menu item for your outlet.</div>
    </div>
    <div class="outlet-badge">
      <svg width="15" height="15" fill="none" stroke="#B8860B" stroke-width="2" viewBox="0 0 24 24">
        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
        <polyline points="9 22 9 12 15 12 15 22"/>
      </svg>
      Outlet: {{ $vendor->nama_vendor }}
    </div>
  </div>

  @if(session('success'))
  <div class="alert-success">{{ session('success') }}</div>
  @endif

  <!-- Form Card -->
  <div class="form-card">

    <!-- Image Upload -->
    <div class="upload-section">
      <div class="upload-label">Menu Image Upload</div>
      <label class="upload-box">
        <input type="file" name="foto" accept="image/*" style="display:none">
        <div class="upload-icon">
          <svg width="22" height="22" fill="none" stroke="#B8860B" stroke-width="2" viewBox="0 0 24 24">
            <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/>
            <circle cx="12" cy="13" r="4"/>
          </svg>
        </div>
        <div class="upload-text">Upload food image</div>
        <div class="upload-hint">Drag and drop or click to browse<br>(Min 800×800px)</div>
      </label>
      <div class="upload-tip">
        <svg width="15" height="15" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <div class="upload-tip-text">High-quality photos increase menu orders by up to 30%.</div>
      </div>
    </div>

    <!-- Form Fields -->
    <form method="POST" enctype="multipart/form-data" style="flex:1;display:flex;flex-direction:column;gap:20px">
      @csrf
      <input type="hidden" name="idvendor" value="{{ $vendor->idvendor }}">

      <div class="field">
        <label class="field-label">Menu Name</label>
        <input class="field-input" type="text" name="nama_menu" placeholder="Enter menu name" required>
      </div>

      <div class="field">
        <label class="field-label">Price</label>
        <div class="price-wrap">
          <span class="price-prefix">Rp</span>
          <input type="number" name="harga" placeholder="0" min="0" required>
        </div>
      </div>

      <div class="form-actions" style="margin-top:auto">
        <a href="/vendor/menu"><button type="button" class="btn-cancel">Cancel</button></a>
        <button type="submit" class="btn-save">Save Item</button>
      </div>
    </form>

  </div>
</main>