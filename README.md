# Culinary Kiosk — Sistem Pemesanan Kantin Multi-Vendor

Platform pemesanan makanan kantin multi-vendor berbasis **Laravel 13** yang mencakup pemesanan pelanggan (guest checkout), pengelolaan keranjang belanja berbasis session, pembayaran non-tunai melalui **Midtrans Snap (Sandbox)**, verifikasi pesanan berbasis **QR Code**, serta modul manajemen data pelanggan.

## Fitur Utama

### 1. Pemesanan Pelanggan (`Culinary Kiosk`)
- **Pemilihan Outlet & Menu Dinamis**: Pelanggan memilih outlet (`vendor`) untuk menampilkan daftar menu yang tersedia (`OrderController@index`).
- **Identitas Tamu (Guest) & Keranjang Belanja**: Pengisian nama pelanggan dan nomor meja secara langsung tanpa registrasi (`session('nama_customer')`, `session('nomor_meja')`), serta pengelolaan item keranjang (`tambah`, `+`, `-`, kalkulasi subtotal) berbasis session (`OrderController@addToCart`, `increase`, `decrease`).
- **Pembayaran Non-Tunai Midtrans**: Pembuatan `snap_token` melalui `midtrans/midtrans-php` (`OrderController@checkout`) dan integrasi pop-up pembayaran **Midtrans Snap Sandbox** pada halaman ringkasan pesanan.
- **Bukti Pembayaran & QR Code**: Setelah pembayaran berhasil dan status diperbarui (`OrderController@updateStatus`), halaman struk (`OrderController@bayarSukses`) menampilkan nomor pesanan dan QR Code berisi JSON `{"idpesanan": ...}` menggunakan `simplesoftwareio/simple-qrcode`.

### 2. Portal Vendor (`CanteenHub`)
- **Autentikasi Vendor**: Login dan logout vendor berbasis session dengan pencocokan `username`, `md5(password)`, dan `role = 'vendor'` pada tabel `users`.
- **Manajemen Menu**: Form penambahan item menu (`nama_menu`, `harga`, `idvendor`) untuk outlet vendor yang sedang login (`OrderController@formMenu`, `storeMenu`).
- **Riwayat Pesanan**: Menampilkan daftar pesanan yang sudah lunas per outlet vendor dengan pagination (`OrderController@pesananLunas`).
- **Pemindai QR Pesanan**: Halaman scanner kamera berbasis `html5-qrcode` dengan umpan balik suara *beep* (Web Audio API) untuk memverifikasi isi pesanan dan status pembayaran pelanggan (`OrderController@scanPesanan`, `scanResult`).

### 3. Manajemen Data Customer
- **Daftar Customer**: Menampilkan seluruh data pelanggan beserta foto yang tersimpan sebagai file path maupun BLOB (`CustomerController@dataCustomer`).
- **Registrasi Customer dengan Kamera & Wilayah Indonesia**: Pengambilan foto via `WebcamJS` serta dropdown wilayah bertingkat (Provinsi, Kota/Kabupaten, Kecamatan, Kelurahan) yang mengambil data dari API Wilayah Indonesia (`emsifa.github.io`) melalui proxy controller:
  - `/customer/tambah1`: Menyimpan foto langsung sebagai binary **BLOB** (`foto_blob`).
  - `/customer/tambah2`: Menyimpan foto ke `public/uploads/customer/` dan menyimpan path-nya ke kolom `foto_path`.

## Tech Stack

| Komponen | Teknologi / Paket |
| --- | --- |
| Backend | PHP `^8.3`, Laravel Framework `^13.0` |
| Database | MySQL (`pemesanan_kantin`) |
| Payment Gateway | `midtrans/midtrans-php` (`^2.6`), Midtrans Snap JS (Sandbox) |
| QR Code | `simplesoftwareio/simple-qrcode` (`^4.2`), `html5-qrcode` (CDN) |
| Frontend & Build | Blade, Tailwind CSS `^4.0`, Vite `^8.0`, Axios, `WebcamJS 1.0.26` |
| Wilayah API | `https://emsifa.github.io/api-wilayah-indonesia/api/` |

## Struktur Proyek

```text
app/
├── Http/Controllers/
│   ├── CustomerController.php   # Data customer, upload foto BLOB/PATH, proxy API wilayah
│   └── OrderController.php      # Pemesanan, keranjang, Midtrans Snap, portal & QR vendor
└── Models/
    ├── Menu.php                 # Model tabel `menu` (primaryKey: `idmenu`)
    └── User.php
resources/views/
├── customer/
│   ├── index.blade.php          # Halaman pilih vendor, menu, & keranjang belanja
│   ├── payment.blade.php        # Ringkasan pesanan & pemanggil Midtrans Snap
│   ├── bayar_sukses.blade.php   # Struk lunas & QR Code verifikasi pesanan
│   ├── data_customer.blade.php  # Tabel data customer
│   ├── tambah_customer1.blade.php # Form customer (simpan foto BLOB)
│   └── tambah_customer2.blade.php # Form customer (simpan foto PATH)
└── vendor/
    ├── login.blade.php          # Halaman login vendor
    ├── menu.blade.php           # Form tambah menu vendor
    ├── pesanan.blade.php        # Riwayat pesanan vendor
    └── scan.blade.php           # Scanner QR pesanan vendor
routes/
└── web.php                      # Definisi seluruh route web & API proxy wilayah
```

## Struktur Tabel Database

> [!NOTE]
> Direktori `database/migrations/` saat ini hanya berisi migration bawaan Laravel (`users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`). Tabel-tabel operasional di bawah ini diidentifikasi langsung dari query pada `OrderController`, `CustomerController`, dan model `Menu`.

### `vendor`
Menyimpan daftar outlet/penjual kantin.
- `idvendor` — Primary key outlet
- `nama_vendor` — Nama outlet/vendor

### `menu`
Menyimpan daftar menu per outlet (direpresentasikan oleh `App\Models\Menu` dengan `$primaryKey = 'idmenu'`).
- `idmenu` — Primary key menu
- `nama_menu` — Nama menu makanan/minuman
- `harga` — Harga satuan menu
- `idvendor` — Relasi ke `vendor.idvendor`
- `path_gambar` — Path gambar menu (opsional / `null`)

### `pesanan`
Menyimpan header transaksi pemesanan pelanggan.
- `idpesanan` — Primary key pesanan
- `nama` — Nama pelanggan (default `'Guest'` jika tidak diisi)
- `total` — Total nominal pembayaran
- `metode_bayar` — Kode metode pembayaran (diset `1` saat checkout)
- `status_bayar` — Status pembayaran (`0` saat dibuat, `1` setelah callback sukses)
- `snap_token` — Token transaksi dari Midtrans Snap

### `detail_pesanan`
Menyimpan rincian item pada setiap pesanan.
- `idmenu` — Relasi ke `menu.idmenu`
- `idpesanan` — Relasi ke `pesanan.idpesanan`
- `jumlah` — Kuantitas item
- `harga` — Harga satuan item saat checkout
- `subtotal` — Total harga per item (`jumlah * harga`)

### `customer`
Menyimpan data pelanggan beserta alamat wilayah dan foto.
- `idcustomer` — Primary key customer
- `nama` — Nama customer
- `alamat` — Alamat lengkap
- `provinsi`, `kota`, `kecamatan`, `kelurahan` — Nama wilayah administratif
- `kodepos` — Kode pos
- `foto_blob` — Data gambar biner (digunakan oleh `/customer/tambah1`)
- `foto_path` — Path relatif file gambar di `public/uploads/customer/` (digunakan oleh `/customer/tambah2`)

### `users` (Autentikasi Vendor)
Selain skema bawaan Laravel, `OrderController@login` dan `OrderController@formMenu` mengakses kolom berikut pada tabel `users`:
- `username` — Username login vendor
- `password` — Hash MD5 password vendor
- `role` — Peran pengguna (bernilai `'vendor'` untuk akun outlet)
- `idvendor` — ID outlet yang terhubung ke tabel `vendor`

## Daftar Endpoint / Route

### Pelanggan & Checkout
| Method | URI | Controller | Keterangan |
| --- | --- | --- | --- |
| `GET` | `/` | `OrderController@index` | Halaman utama pemilihan outlet & menu |
| `POST` | `/add-to-cart` | `OrderController@addToCart` | Tambah item menu ke session keranjang |
| `POST` | `/cart/increase` | `OrderController@increase` | Tambah kuantitas item di keranjang |
| `POST` | `/cart/decrease` | `OrderController@decrease` | Kurangi/hapus item di keranjang |
| `POST` | `/checkout` | `OrderController@checkout` | Simpan pesanan & buat Midtrans Snap Token |
| `POST` | `/update-status` | `OrderController@updateStatus` | Perbarui `status_bayar` menjadi `1` |
| `GET` | `/bayar-sukses/{id}` | `OrderController@bayarSukses` | Tampilkan struk lunas & QR Code pesanan |

### Portal Vendor
| Method | URI | Controller | Keterangan |
| --- | --- | --- | --- |
| `GET` | `/vendor/login` | `OrderController@loginForm` | Form login vendor |
| `POST` | `/vendor/login` | `OrderController@login` | Proses autentikasi vendor |
| `GET` | `/vendor/logout` | `OrderController@logout` | Hapus session vendor |
| `GET` | `/vendor/menu` | `OrderController@formMenu` | Form tambah item menu vendor |
| `POST` | `/vendor/menu` | `OrderController@storeMenu` | Simpan item menu baru |
| `GET` | `/vendor/pesanan` | `OrderController@pesananLunas` | Daftar pesanan lunas milik vendor |
| `GET` | `/vendor/scan` | `OrderController@scanPesanan` | Halaman scanner QR Code pesanan |
| `POST` | `/vendor/scan-result` | `OrderController@scanResult` | Verifikasi JSON QR pesanan untuk vendor |

### Customer & API Wilayah
| Method | URI | Controller | Keterangan |
| --- | --- | --- | --- |
| `GET` | `/customer/data` | `CustomerController@dataCustomer` | Tampilkan daftar customer |
| `GET` / `POST` | `/customer/tambah1` | `CustomerController@formCustomer1` / `storeCustomer1` | Tambah customer dengan foto BLOB |
| `GET` / `POST` | `/customer/tambah2` | `CustomerController@formCustomer2` / `storeCustomer2` | Tambah customer dengan foto PATH |
| `GET` | `/api/provinsi` | `CustomerController@getProvinsi` | Proxy daftar provinsi Indonesia |
| `GET` | `/api/kota/{provinceId}` | `CustomerController@getKota` | Proxy daftar kota/kabupaten |
| `GET` | `/api/kecamatan/{regencyId}` | `CustomerController@getKecamatan` | Proxy daftar kecamatan |
| `GET` | `/api/kelurahan/{districtId}` | `CustomerController@getKelurahan` | Proxy daftar kelurahan |

## Instalasi & Menjalankan Secara Lokal

1. **Instal dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi Environment**
   Salin `.env.example` menjadi `.env` (jika belum ada), lalu sesuaikan koneksi database MySQL dan kredensial Midtrans Sandbox:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pemesanan_kantin
   DB_USERNAME=root
   DB_PASSWORD=

   MIDTRANS_SERVER_KEY=Mid-server-xxxxxxxxxxxxxxxxxxxx
   MIDTRANS_CLIENT_KEY=Mid-client-xxxxxxxxxxxxxxxxxxxx
   ```

3. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

4. **Siapkan Database**
   Pastikan database MySQL `pemesanan_kantin` telah berisi tabel `vendor`, `menu`, `pesanan`, `detail_pesanan`, `customer`, dan `users` sesuai struktur di atas.

5. **Jalankan Server Pengembangan**
   ```bash
   composer run dev
   ```
   Atau jalankan server Laravel dan Vite secara terpisah:
   ```bash
   php artisan serve
   npm run dev
   ```

> [!IMPORTANT]
> Integrasi pembayaran pada kode saat ini menggunakan mode **Midtrans Sandbox** (`\Midtrans\Config::$isProduction = false` dan script `https://app.sandbox.midtrans.com/snap/snap.js`). Pastikan kunci yang digunakan di `.env` adalah kredensial Sandbox.
