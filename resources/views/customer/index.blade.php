<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

  :root {
    --primary:   #F59E0B;
    --primary-light: #FEF3C7;
    --primary-hover: #D97706;
    --secondary: #111827;
    --tertiary:  #10B981;
    --neutral:   #6B7280;
    --neutral-light: #F3F4F6;
    --border:    #E5E7EB;
    --white:     #ffffff;
    --bg:        #F9FAFB;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--bg);
    color: var(--secondary);
    min-height: 100vh;
  }

  /* ── TOPBAR ── */
  .topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 36px;
    background: var(--white);
    border-bottom: 1px solid var(--border);
  }

  .topbar-left {
    display: flex;
    flex-direction: column;
    gap: 2px;
  }

  .topbar-left p {
    font-size: 13px;
    color: var(--neutral);
    font-weight: 400;
  }

  .topbar h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary);
    letter-spacing: 0.3px;
  }

  .topbar-right {
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .topbar a {
    font-size: 13px;
    color: var(--primary);
    text-decoration: none;
    border: 1.5px solid var(--primary);
    padding: 6px 16px;
    border-radius: 24px;
    font-weight: 600;
    transition: background 0.15s, color 0.15s;
  }

  .topbar a:hover {
    background: var(--primary-light);
  }

  /* ── LAYOUT ── */
  .kantin-layout {
    display: grid;
    grid-template-columns: 1fr 340px;
    min-height: calc(100vh - 61px);
    align-items: start;
  }

  /* ── MAIN ── */
  .main {
    padding: 32px 36px;
  }

  .main-header {
    margin-bottom: 28px;
  }

  .main-header h2 {
    font-size: 26px;
    font-weight: 700;
    color: var(--secondary);
    margin-bottom: 4px;
  }

  .main-header p {
    font-size: 14px;
    color: var(--neutral);
  }

  /* ── VENDOR SELECT AREA ── */
  .vendor-select-area {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 32px;
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .vendor-select-area label {
    font-size: 13px;
    font-weight: 600;
    color: var(--neutral);
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .vendor-select-area select {
    flex: 1;
    padding: 10px 16px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    background: var(--bg);
    color: var(--secondary);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    outline: none;
    appearance: auto;
    transition: border-color 0.15s;
    max-width: 280px;
  }

  .vendor-select-area select:focus {
    border-color: var(--primary);
  }

  /* ── SECTION TITLE ── */
  .section-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
  }

  .section-title .vendor-icon {
    width: 30px;
    height: 30px;
    background: var(--primary-light);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
  }

  .section-title h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--secondary);
  }

  /* ── MENU GRID ── */
  .menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 18px;
  }

  .card {
    background: var(--white);
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--border);
    transition: box-shadow 0.2s, transform 0.15s;
    position: relative;
  }

  .card:hover {
    box-shadow: 0 8px 28px rgba(245, 158, 11, 0.13);
    transform: translateY(-3px);
  }

  .card-img-wrap {
    position: relative;
  }

  .card img {
    width: 100%;
    height: 148px;
    object-fit: cover;
    display: block;
  }

  .card-img-placeholder {
    width: 100%;
    height: 148px;
    background: var(--primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
  }

  .badge-popular {
    position: absolute;
    top: 10px;
    left: 10px;
    background: var(--primary);
    color: var(--white);
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    letter-spacing: 0.3px;
  }

  .card-body {
    padding: 14px 16px 16px;
  }

  .card-body b {
    font-size: 15px;
    font-weight: 600;
    color: var(--secondary);
    display: block;
    margin-bottom: 4px;
  }

  .card-body .desc {
    font-size: 12px;
    color: var(--neutral);
    line-height: 1.5;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .price {
    color: var(--primary);
    font-weight: 700;
    font-size: 16px;
    display: block;
    margin-bottom: 12px;
  }

  .btn-add {
    width: 100%;
    background: var(--white);
    color: var(--secondary);
    border: 1.5px solid var(--border);
    padding: 9px 0;
    border-radius: 10px;
    cursor: pointer;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.2px;
    transition: background 0.15s, border-color 0.15s, color 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  .btn-add:hover {
    background: var(--primary-light);
    border-color: var(--primary);
    color: var(--primary-hover);
  }

  .btn-add:active { transform: scale(0.97); }

  /* ── HIDDEN ADD FORM (inline menu select) ── */
  .inline-add-form {
    margin-bottom: 0;
  }

  .inline-add-form select {
    display: none;
  }

  /* ── CART ── */
  .cart {
    background: var(--white);
    padding: 28px 22px;
    border-left: 1px solid var(--border);
    min-height: calc(100vh - 61px);
    position: sticky;
    top: 0;
  }

  .cart-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
  }

  .cart-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--secondary);
  }

  .cart-meta {
    font-size: 12px;
    color: var(--neutral);
    margin-bottom: 22px;
  }

  /* tabs */
  .cart-tabs {
    display: flex;
    gap: 0;
    border: 1px solid var(--border);
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 22px;
  }

  .cart-tab {
    flex: 1;
    padding: 8px 12px;
    font-size: 13px;
    font-weight: 500;
    color: var(--neutral);
    background: var(--neutral-light);
    border: none;
    cursor: pointer;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: background 0.15s, color 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  .cart-tab.active {
    background: var(--primary-light);
    color: var(--primary-hover);
    font-weight: 600;
  }

  /* order items */
  .cart-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 12px 0;
    border-bottom: 1px solid var(--neutral-light);
    gap: 8px;
  }

  .cart-item-info {
    flex: 1;
  }

  .cart-item-name {
    font-size: 14px;
    font-weight: 500;
    color: var(--secondary);
    display: block;
    margin-bottom: 2px;
  }

  .cart-item-note {
    font-size: 12px;
    color: var(--neutral);
  }

  .cart-item-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 6px;
  }

  .cart-item-price {
    font-size: 14px;
    font-weight: 600;
    color: var(--secondary);
    white-space: nowrap;
  }

  .qty-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--neutral-light);
    border-radius: 8px;
    padding: 3px 8px;
  }

  .qty-controls form {
    display: flex;
    align-items: center;
    margin: 0;
    padding: 0;
  }

  .qty-controls span {
    font-size: 13px;
    font-weight: 600;
    color: var(--secondary);
    min-width: 14px;
    text-align: center;
  }

  .qty-btn {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    color: var(--primary);
    font-size: 16px;
    font-weight: 700;
    line-height: 1;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .qty-btn:hover { opacity: 0.7; transform: none; }

  /* subtotal */
  .cart-subtotal {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 18px;
    padding-top: 4px;
  }

  .cart-subtotal-label {
    font-size: 14px;
    color: var(--neutral);
    font-weight: 500;
  }

  .cart-subtotal-amount {
    font-size: 22px;
    font-weight: 700;
    color: var(--secondary);
  }

  .btn-checkout {
    width: 100%;
    margin-top: 18px;
    padding: 14px;
    font-size: 15px;
    font-weight: 700;
    border-radius: 12px;
    letter-spacing: 0.3px;
    background: var(--primary);
    color: var(--white);
    border: none;
    cursor: pointer;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: background 0.15s, transform 0.1s;
  }

  .btn-checkout:hover { background: var(--primary-hover); transform: translateY(-1px); }
  .btn-checkout:active { transform: scale(0.97); }

  .cart-empty {
    text-align: center;
    padding: 40px 0;
    color: var(--neutral);
    font-size: 14px;
  }

  .cart-empty-icon {
    font-size: 36px;
    margin-bottom: 10px;
    display: block;
  }

  /* ── EMPTY STATE ── */
  .empty-vendor {
    text-align: center;
    padding: 60px 0;
    color: var(--neutral);
  }

  .empty-vendor-icon {
    font-size: 48px;
    margin-bottom: 14px;
    display: block;
  }

  .empty-vendor h4 {
    font-size: 16px;
    font-weight: 600;
    color: var(--secondary);
    margin-bottom: 6px;
  }

  .empty-vendor p {
    font-size: 14px;
    color: var(--neutral);
  }

  .cart-customer-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--border);
  }

  .cart-input-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .cart-input-group label {
    font-size: 11px;
    font-weight: 600;
    color: var(--neutral);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .cart-input-group input {
    padding: 8px 12px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
    font-weight: 500;
    color: var(--secondary);
    background: var(--bg);
    outline: none;
    transition: border-color 0.15s;
    width: 100%;
  }

  .cart-input-group input:focus {
    border-color: var(--primary);
  }

  .cart-input-group input::placeholder {
    color: #C0C4CC;
    font-weight: 400;
  }
</style>

<!-- TOPBAR -->
<div class="topbar">
  <div class="topbar-left">
    <h3>Culinary Kiosk</h3>
    <p>Selamat datang di sistem kantin kami</p>
  </div>
  <div class="topbar-right">
    <a href="/vendor/login">Login Outlet</a>
  </div>
</div>

<div class="kantin-layout">

  <!-- ── MAIN CONTENT ── -->
  <div class="main">

    <div class="main-header">
      <h2>Choose Your Meal</h2>
      <p>Pilih outlet untuk mulai memesan</p>
    </div>

    <!-- STEP 1: PILIH VENDOR -->
    <div class="vendor-select-area">
      <label>Select Outlet</label>
      <form method="GET" style="flex:1; display:flex; align-items:center; gap:12px; margin:0;">
        <select name="idvendor" onchange="this.form.submit()">
          <option value="">Pilih outlet...</option>
          @foreach($vendors as $vendor)
            <option value="{{ $vendor->idvendor }}"
              {{ request('idvendor') == $vendor->idvendor ? 'selected' : '' }}>
              {{ $vendor->nama_vendor }}
            </option>
          @endforeach
        </select>
      </form>
    </div>

    <!-- STEP 2: MENU GRID (muncul setelah vendor dipilih) -->
    @if(request('idvendor') && count($menus) > 0)

      <div class="section-title">
        <div class="vendor-icon">🍽️</div>
        <h3>Menu dari: {{ $vendors->where('idvendor', request('idvendor'))->first()?->nama_vendor ?? '' }}</h3>
      </div>

      <div class="menu-grid">
        @foreach($menus as $i => $menu)
          <div class="card">
            <div class="card-img-wrap">
              @if($menu->path_gambar)
                <img src="{{ $menu->path_gambar }}" alt="{{ $menu->nama_menu }}">
              @else
                <div class="card-img-placeholder">🍱</div>
              @endif
              @if($i === 0)
                <span class="badge-popular">Popular</span>
              @endif
            </div>

            <div class="card-body">
              <b>{{ $menu->nama_menu }}</b>
              <span class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>

              <form action="/add-to-cart" method="POST" class="inline-add-form">
                @csrf
                <input type="hidden" name="idmenu" value="{{ $menu->idmenu }}">
                <input type="hidden" name="idvendor" value="{{ request('idvendor') }}">
                <button type="submit" class="btn-add">
                  <span style="font-size:15px;">+</span> Add to Order
                </button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

    @elseif(request('idvendor') && count($menus) === 0)
      <div class="empty-vendor">
        <span class="empty-vendor-icon">🍽️</span>
        <h4>Belum ada menu</h4>
        <p>Vendor ini belum menambahkan menu.</p>
      </div>
    @else
      <div class="empty-vendor">
        <span class="empty-vendor-icon">👆</span>
        <h4>Pilih outlet dulu</h4>
        <p>Menu akan tampil setelah kamu memilih outlet.</p>
      </div>
    @endif

  </div>

  <!-- ── CART ── -->
  <div class="cart">

    <div class="cart-header">
      <h3>Your Selection</h3>
    </div>

    <!-- Customer Info: diisi customer sendiri -->
    <div class="cart-customer-info">
      <div class="cart-input-group">
        <label>Nama</label>
        <input type="text" name="nama_customer" placeholder="Nama kamu..." value="{{ session('nama_customer', '') }}">
      </div>
      <div class="cart-input-group">
        <label>Meja</label>
        <input type="text" name="nomor_meja" placeholder="No. meja..." value="{{ session('nomor_meja', '') }}">
      </div>
    </div>

    @php
      $cart = session('cart', []);
      $total = 0;

      // Group berdasarkan 'id' (key yg dipakai controller) 
      $grouped = [];
      foreach ($cart as $item) {
        $key = $item['id'];
        if (isset($grouped[$key])) {
          $grouped[$key]['qty']++;
          $grouped[$key]['subtotal'] += $item['harga'];
        } else {
          $grouped[$key] = [
            'id'       => $item['id'],
            'nama'     => $item['nama'],
            'harga'    => $item['harga'],
            'qty'      => 1,
            'subtotal' => $item['harga'],
          ];
        }
      }
    @endphp

    @if(count($grouped) > 0)

      <div id="cart-items">
        @foreach($grouped as $item)
          @php $total += $item['subtotal']; @endphp
          <div class="cart-item"
               data-id="{{ $item['id'] }}"
               data-harga="{{ $item['harga'] }}"
               data-qty="{{ $item['qty'] }}">
            <div class="cart-item-info">
              <span class="cart-item-name">{{ $item['nama'] }}</span>
              <span class="cart-item-note">Rp {{ number_format($item['harga'], 0, ',', '.') }} / item</span>
            </div>
            <div class="cart-item-right">
              <span class="cart-item-price">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
              <div class="qty-controls">
                <button type="button" class="qty-btn btn-decrease">−</button>
                <span class="qty-display">{{ $item['qty'] }}</span>
                <button type="button" class="qty-btn btn-increase">+</button>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="cart-subtotal">
        <span class="cart-subtotal-label">Subtotal</span>
        <span class="cart-subtotal-amount" id="subtotal-display">Rp {{ number_format($total, 0, ',', '.') }}</span>
      </div>

      <form action="/checkout" method="POST" id="checkout-form">
        @csrf
        {{-- Cart data dikirim sebagai JSON, diparse controller saat checkout --}}
        <input type="hidden" name="cart_data" id="cart-data-input">
        <input type="hidden" name="nama_customer" id="nama-input">
        <input type="hidden" name="nomor_meja" id="meja-input">
        <button class="btn-checkout" id="btn-checkout">Proceed to Checkout</button>
      </form>

    @else
      <div class="cart-empty">
        <span class="cart-empty-icon">🛒</span>
        <p>Keranjang masih kosong.<br>Tambahkan menu untuk mulai.</p>
      </div>
    @endif

  </div>

</div>

<script>
(function () {
  // Format angka ke Rp x.xxx.xxx
  function rupiah(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
  }

  function recalc() {
    var items  = document.querySelectorAll('#cart-items .cart-item');
    var total  = 0;

    items.forEach(function (row) {
      var qty    = parseInt(row.dataset.qty);
      var harga  = parseInt(row.dataset.harga);
      var sub    = qty * harga;
      total     += sub;

      row.querySelector('.qty-display').textContent   = qty;
      row.querySelector('.cart-item-price').textContent = rupiah(sub);
    });

    var el = document.getElementById('subtotal-display');
    if (el) el.textContent = rupiah(total);
  }

  // Increase
  document.querySelectorAll('.btn-increase').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var row = btn.closest('.cart-item');
      row.dataset.qty = parseInt(row.dataset.qty) + 1;

      // Tambah 1 item ke session via AJAX
      fetch('/cart/increase', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ id: row.dataset.id })
      });

      recalc();
    });
  });

  // Decrease
  document.querySelectorAll('.btn-decrease').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var row = btn.closest('.cart-item');
      var qty = parseInt(row.dataset.qty);

      if (qty <= 1) {
        // Hapus item dari DOM & session
        fetch('/cart/decrease', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
          body: JSON.stringify({ id: row.dataset.id })
        });
        row.remove();
        recalc();

        // Kalau cart kosong, reload supaya tampil empty state
        if (!document.querySelector('#cart-items .cart-item')) {
          setTimeout(function () { location.reload(); }, 300);
        }
        return;
      }

      row.dataset.qty = qty - 1;

      fetch('/cart/decrease', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ id: row.dataset.id })
      });

      recalc();
    });
  });

  // Sebelum checkout, kumpulkan state cart dari DOM dan isi ke form
  var checkoutForm = document.getElementById('checkout-form');
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', function () {
      var cartData = [];
      document.querySelectorAll('#cart-items .cart-item').forEach(function (row) {
        cartData.push({
          id:    parseInt(row.dataset.id),
          qty:   parseInt(row.dataset.qty),
          harga: parseInt(row.dataset.harga)
        });
      });
      document.getElementById('cart-data-input').value = JSON.stringify(cartData);
      document.getElementById('nama-input').value  = document.querySelector('input[name="nama_customer"]').value;
      document.getElementById('meja-input').value  = document.querySelector('input[name="nomor_meja"]').value;
    });
  }
})();
</script>