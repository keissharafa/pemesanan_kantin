<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html {
    min-height: 100%;
    background: #F9FAFB;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
  }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    width: 100%;
    max-width: 420px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
  }

  .brand {
    font-size: 18px;
    font-weight: 700;
    color: #F59E0B;
    letter-spacing: 0.3px;
  }

  .card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #E5E7EB;
    padding: 32px 28px;
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 0;
  }

  .card-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    margin-bottom: 24px;
    text-align: center;
  }

  .icon-wrap {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #FEF3C7;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 4px;
  }

  .card-header h2 {
    font-size: 17px;
    font-weight: 700;
    color: #111827;
  }

  .card-header p {
    font-size: 13px;
    color: #6B7280;
  }

  .info-row {
    display: flex;
    gap: 8px;
    margin-bottom: 18px;
  }

  .info-pill {
    flex: 1;
    background: #F3F4F6;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 11px;
    color: #6B7280;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    display: flex;
    flex-direction: column;
    gap: 3px;
  }

  .info-pill span {
    font-size: 14px;
    font-weight: 600;
    color: #111827;
    text-transform: none;
    letter-spacing: 0;
  }

  .order-items {
    border: 1px solid #F3F4F6;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 16px;
  }

  .order-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 11px 14px;
    border-bottom: 1px solid #F3F4F6;
    font-size: 14px;
  }

  .order-row:last-child { border-bottom: none; }

  .order-row .item-name { font-weight: 500; color: #111827; }
  .order-row .item-qty { font-size: 12px; color: #9CA3AF; margin-top: 2px; }
  .order-row .item-price { font-weight: 600; color: #111827; white-space: nowrap; }

  .total-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    padding: 4px 0 22px;
  }

  .total-label { font-size: 14px; color: #6B7280; font-weight: 500; }
  .total-amount { font-size: 24px; font-weight: 700; color: #111827; }

  .btn-pay {
    width: 100%;
    padding: 14px;
    background: #F59E0B;
    color: #fff;
    border: none;
    border-radius: 12px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    margin-bottom: 12px;
    transition: background 0.15s, transform 0.1s;
  }

  .btn-pay:hover { background: #D97706; }
  .btn-pay:active { transform: scale(0.98); }

  .status-hint {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-size: 13px;
    color: #9CA3AF;
  }

  .dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10B981;
    animation: blink 1.4s infinite;
    flex-shrink: 0;
  }

  @keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.25; }
  }

  .launched .dot { background: #F59E0B; }
  .launched .status-hint-text::before { content: 'Halaman pembayaran sudah terbuka'; }
  .status-hint-text::before { content: 'Membuka halaman pembayaran...'; }
</style>

<div class="brand">Culinary Kiosk</div>

<div class="card">
  <div class="card-header">
    <div class="icon-wrap">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
           stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 14l2 2 4-4"/>
        <rect x="3" y="3" width="18" height="18" rx="4"/>
      </svg>
    </div>
    <h2>Ringkasan Pesanan</h2>
    <p>Periksa pesananmu sebelum bayar</p>
  </div>

  <div class="info-row">
    <div class="info-pill">
      Nama
      <span>{{ session('nama_customer', 'Guest') }}</span>
    </div>
    <div class="info-pill">
      Meja
      <span>{{ session('nomor_meja', '-') }}</span>
    </div>
  </div>

  {{-- Order items dari session (opsional, tergantung kamu pass $cart ke view ini) --}}
  @if(isset($cart) && count($cart) > 0)
    @php
      $grouped = [];
      foreach ($cart as $item) {
        $key = $item['id'];
        if (isset($grouped[$key])) {
          $grouped[$key]['qty']++;
          $grouped[$key]['subtotal'] += $item['harga'];
        } else {
          $grouped[$key] = ['nama' => $item['nama'], 'harga' => $item['harga'], 'qty' => 1, 'subtotal' => $item['harga']];
        }
      }
    @endphp
    <div class="order-items">
      @foreach($grouped as $item)
        <div class="order-row">
          <div>
            <div class="item-name">{{ $item['nama'] }}</div>
            <div class="item-qty">x{{ $item['qty'] }}</div>
          </div>
          <div class="item-price">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
        </div>
      @endforeach
    </div>

    <div class="total-row">
      <span class="total-label">Total</span>
      <span class="total-amount">Rp {{ number_format(array_sum(array_column($grouped, 'subtotal')), 0, ',', '.') }}</span>
    </div>
  @endif

  <button class="btn-pay" id="pay-button">Bayar Sekarang</button>

  <div class="status-hint" id="status-hint">
    <span class="dot"></span>
    <span class="status-hint-text"></span>
  </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
(function () {
  var snapToken = '{{ $snapToken }}';
  var idpesanan = '{{ $idpesanan }}';
  var csrfToken = '{{ csrf_token() }}';

  function updateStatus(paid) {
    return fetch('/update-status', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify({ id: idpesanan, paid: paid })
    });
  }

  function launchSnap() {
    snap.pay(snapToken, {
      onSuccess: function (result) {
        updateStatus(true).then(function () {
          window.location.href = '/bayar-sukses/' + idpesanan;
        });
      },
      onPending: function (result) {
        document.getElementById('status-hint').classList.add('launched');
      },
      onError: function (result) {
        document.getElementById('pay-button').textContent = 'Coba Lagi';
        document.querySelector('.dot').style.background = '#EF4444';
        document.querySelector('.status-hint-text').style.setProperty('--t', '"Pembayaran gagal"');
      },
      onClose: function () {
        document.getElementById('status-hint').classList.add('launched');
      }
    });
  }

  // Auto-launch saat halaman siap
  window.addEventListener('load', function () {
    setTimeout(launchSnap, 600);
  });

  // Fallback tombol manual
  document.getElementById('pay-button').addEventListener('click', launchSnap);
})();
</script>