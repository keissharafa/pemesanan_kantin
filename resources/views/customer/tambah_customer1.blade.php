<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    font-family: "Inter", "Plus Jakarta Sans", Arial, sans-serif;
    background: #f4eff7;
    color: #1f2937;
    min-height: 100vh;
    padding: 36px;
  }

  .page-wrapper {
    max-width: 1000px;
    margin: 0 auto;
  }

  .card {
    background: #ffffff;
    border-radius: 8px;
    padding: 34px 38px;
    box-shadow: 0 8px 24px rgba(116, 78, 150, 0.08);
  }

  .header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 28px;
  }

  .header-left h1 {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 8px;
    letter-spacing: 0.4px;
  }

  .header-left p {
    font-size: 15px;
    color: #6b7280;
  }

  .btn-back {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    background: #f7f7f9;
    color: #111827;
  }

  form {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 30px;
    align-items: start;
  }

  .form-section {
    display: flex;
    flex-direction: column;
    gap: 18px;
  }

  .input-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  label {
    font-size: 14px;
    font-weight: 600;
    color: #1f2937;
  }

  input[type="text"],
select {
  width: 100%;
  padding: 13px 16px;
  border: 1px solid #e5e7eb;
  border-radius: 4px;
  font-size: 14px;
  color: #1f2937;
  background: #ffffff;
  outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}

input[type="text"]:focus,
select:focus {
  border-color: #b566ff;
  box-shadow: 0 0 0 3px rgba(181, 102, 255, 0.14);
}

select:disabled {
  background: #f7f7f9;
  color: #9ca3af;
  cursor: not-allowed;
}

  input[type="text"]::placeholder {
    color: #b8bdc8;
  }

  input[type="text"]:focus {
    border-color: #b566ff;
    box-shadow: 0 0 0 3px rgba(181, 102, 255, 0.14);
  }

  .camera-card {
    border: 1px solid #ece7f1;
    border-radius: 8px;
    padding: 18px;
    background: #fbf9fd;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .camera-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .camera-title h3 {
    font-size: 16px;
    color: #1f2937;
  }

  .badge {
    background: #f1e4ff;
    color: #9b4dff;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 20px;
  }

  #camera,
  #result {
    width: 100%;
    min-height: 240px;
    border: 1px dashed #d9c8e8;
    border-radius: 6px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    color: #9ca3af;
    font-size: 13px;
  }

  #camera video {
    transform: scaleX(-1) !important; /* mirror supaya ga bingung pas ambil foto (camera) */
  }
  #result img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    transform: scaleX(1) !important; /* balik lagi supaya hasil foto ga mirror (camera)*/
  }

  .camera-placeholder {
    text-align: center;
    line-height: 1.6;
  }

  .button-row {
    display: flex;
    gap: 12px;
    margin-top: 8px;
  }

  button,
  .btn {
    border: none;
    cursor: pointer;
    border-radius: 4px;
    padding: 12px 18px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: opacity 0.15s, transform 0.1s;
  }

  button:hover,
  .btn:hover {
    opacity: 0.92;
  }

  button:active {
    transform: scale(0.98);
  }

  .btn-primary {
    background: #b566ff;
    color: #ffffff;
  }

  .btn-secondary {
    background: #f7f7f9;
    color: #111827;
  }

  .btn-camera {
    background: #9b4dff;
    color: #ffffff;
    width: 100%;
  }

  .note {
    font-size: 13px;
    color: #6b7280;
    line-height: 1.6;
  }

  @media (max-width: 900px) {
    form {
      grid-template-columns: 1fr;
    }

    body {
      padding: 18px;
    }

    .card {
      padding: 24px 20px;
    }

    .header {
      flex-direction: column;
    }
  }
</style>

<div class="page-wrapper">
  <div class="card">

    <div class="header">
      <div class="header-left">
        <h1>Tambah Customer 1</h1>
        <p>Ambil foto customer melalui kamera dan simpan sebagai BLOB di database.</p>
      </div>

      <a href="/customer/data" class="btn-back">← Data Customer</a>
    </div>

    <form method="POST" action="/customer/tambah1">
      @csrf

      <div class="form-section">
        <div class="input-group">
          <label>Nama</label>
          <input type="text" name="nama" placeholder="Masukkan nama customer" required>
        </div>

        <div class="input-group">
          <label>Alamat</label>
          <input type="text" name="alamat" placeholder="Masukkan alamat customer">
        </div>

        <div class="input-group">
  <label>Provinsi</label>
  <select name="provinsi" id="provinsi" required>
    <option value="">Loading provinsi...</option>
  </select>
</div>

<div class="input-group">
  <label>Kota / Kabupaten</label>
  <select name="kota" id="kota" required disabled>
    <option value="">Pilih Provinsi dulu</option>
  </select>
</div>

<div class="input-group">
  <label>Kecamatan</label>
  <select name="kecamatan" id="kecamatan" required disabled>
    <option value="">Pilih Kota dulu</option>
  </select>
</div>

<div class="input-group">
  <label>Kelurahan</label>
  <select name="kelurahan" id="kelurahan" required disabled>
    <option value="">Pilih Kecamatan dulu</option>
  </select>
</div>

<div class="input-group">
          <label>Kode Pos</label>
          <input type="text" name="kodepos" placeholder="Masukkan Kode Pos Anda">
        </div>

        <input type="hidden" name="foto" id="foto">

        <div class="button-row">
          <button type="submit" class="btn-primary">Simpan Data</button>
          <a href="/customer/data" class="btn btn-secondary">Cancel</a>
        </div>
      </div>

      <div class="camera-card">
        <div class="camera-title">
          <h3>Foto Customer</h3>
          <span class="badge">BLOB</span>
        </div>

        <div id="camera">
          <div class="camera-placeholder">
            Kamera akan tampil di sini.<br>
            Izinkan akses kamera dari browser.
          </div>
        </div>

        <button type="button" class="btn-camera" onclick="takeSnapshot()">Ambil Foto</button>

        <div id="result">
          <div class="camera-placeholder">
            Hasil foto akan muncul di sini.
          </div>
        </div>

        <p class="note">
          Foto yang diambil akan dikirim dalam format base64 lalu disimpan langsung sebagai BLOB pada tabel customer.
        </p>
      </div>
    </form>

  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>

<<script>
  Webcam.set({
    width: 320,
    height: 240,
    image_format: 'jpeg',
    jpeg_quality: 90
  });

  Webcam.attach('#camera');

  function takeSnapshot() {
    Webcam.snap(function(data_uri) {

      // Buat image sementara dari hasil snapshot
      let img = new Image();

      img.onload = function () {
        let canvas = document.createElement('canvas');
        let ctx = canvas.getContext('2d');

        canvas.width = img.width;
        canvas.height = img.height;

        // Balik horizontal supaya hasil foto tidak mirror
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(img, 0, 0);

        // Ambil hasil foto yang sudah dibenerin
        let fixedDataUri = canvas.toDataURL('image/jpeg', 0.9);

        // Tampilkan hasil foto yang sudah tidak mirror
        document.getElementById('result').innerHTML =
          '<img src="' + fixedDataUri + '" alt="Foto Customer">';

        // Simpan base64 yang sudah tidak mirror ke hidden input
        document.getElementById('foto').value = fixedDataUri;
      };

      img.src = data_uri;
    });
  }

  const provinsiSelect = document.getElementById('provinsi');
  const kotaSelect = document.getElementById('kota');
  const kecamatanSelect = document.getElementById('kecamatan');
  const kelurahanSelect = document.getElementById('kelurahan');

  async function fetchAPI(url) {
    const response = await fetch(url);
    if (!response.ok) throw new Error('Gagal mengambil data');
    return await response.json();
  }

  function resetSelect(select, placeholder, disabled = true) {
    select.innerHTML = `<option value="">${placeholder}</option>`;
    select.disabled = disabled;
  }

  function addOptions(select, items) {
    items.forEach(item => {
      const option = document.createElement('option');
      option.value = `${item.id}|${item.name}`;
      option.textContent = item.name;
      select.appendChild(option);
    });
  }

  function getSelectedId(select) {
    return select.value ? select.value.split('|')[0] : '';
  }

  async function loadProvinsi() {
    resetSelect(provinsiSelect, 'Loading provinsi...', true);

    try {
      const provinsi = await fetchAPI('/api/provinsi');
      resetSelect(provinsiSelect, 'Pilih Provinsi', false);
      addOptions(provinsiSelect, provinsi);
    } catch (error) {
      resetSelect(provinsiSelect, 'Gagal memuat provinsi', true);
      console.error(error);
    }
  }

  provinsiSelect.addEventListener('change', async function () {
    const provinsiId = getSelectedId(provinsiSelect);

    resetSelect(kotaSelect, 'Loading kota...', true);
    resetSelect(kecamatanSelect, 'Pilih Kota dulu', true);
    resetSelect(kelurahanSelect, 'Pilih Kecamatan dulu', true);

    if (!provinsiId) {
      resetSelect(kotaSelect, 'Pilih Provinsi dulu', true);
      return;
    }

    try {
      const kota = await fetchAPI('/api/kota/' + provinsiId);
      resetSelect(kotaSelect, 'Pilih Kota / Kabupaten', false);
      addOptions(kotaSelect, kota);
    } catch (error) {
      resetSelect(kotaSelect, 'Gagal memuat kota', true);
      console.error(error);
    }
  });

  kotaSelect.addEventListener('change', async function () {
    const kotaId = getSelectedId(kotaSelect);

    resetSelect(kecamatanSelect, 'Loading kecamatan...', true);
    resetSelect(kelurahanSelect, 'Pilih Kecamatan dulu', true);

    if (!kotaId) {
      resetSelect(kecamatanSelect, 'Pilih Kota dulu', true);
      return;
    }

    try {
      const kecamatan = await fetchAPI('/api/kecamatan/' + kotaId);
      resetSelect(kecamatanSelect, 'Pilih Kecamatan', false);
      addOptions(kecamatanSelect, kecamatan);
    } catch (error) {
      resetSelect(kecamatanSelect, 'Gagal memuat kecamatan', true);
      console.error(error);
    }
  });

  kecamatanSelect.addEventListener('change', async function () {
    const kecamatanId = getSelectedId(kecamatanSelect);

    resetSelect(kelurahanSelect, 'Loading kelurahan...', true);

    if (!kecamatanId) {
      resetSelect(kelurahanSelect, 'Pilih Kecamatan dulu', true);
      return;
    }

    try {
      const kelurahan = await fetchAPI('/api/kelurahan/' + kecamatanId);
      resetSelect(kelurahanSelect, 'Pilih Kelurahan / Desa', false);
      addOptions(kelurahanSelect, kelurahan);
    } catch (error) {
      resetSelect(kelurahanSelect, 'Gagal memuat kelurahan', true);
      console.error(error);
    }
  });

  loadProvinsi();
</script>