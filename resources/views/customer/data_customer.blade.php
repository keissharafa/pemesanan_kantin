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
    max-width: 1100px;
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

  .action-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  .btn {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    border: none;
    cursor: pointer;
  }

  .btn-primary {
    background: #b566ff;
    color: #ffffff;
  }

  .btn-secondary {
    background: #f7f7f9;
    color: #111827;
  }

  .table-card {
    border: 1px solid #ece7f1;
    border-radius: 6px;
    overflow: hidden;
    background: #ffffff;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  thead {
    background: #fbf9fd;
  }

  th {
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    color: #6b7280;
    padding: 16px 18px;
    border-bottom: 1px solid #ece7f1;
    letter-spacing: 0.3px;
  }

  td {
    font-size: 14px;
    color: #1f2937;
    padding: 16px 18px;
    border-bottom: 1px solid #f0edf3;
    vertical-align: middle;
  }

  tr:last-child td {
    border-bottom: none;
  }

  tr:hover {
    background: #fcfaff;
  }

  .photo-box {
    width: 70px;
    height: 70px;
    border-radius: 6px;
    background: #f2eef7;
    border: 1px solid #e7dff0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    color: #9ca3af;
    font-size: 12px;
  }

  .photo-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .empty-state {
    text-align: center;
    padding: 34px;
    color: #6b7280;
    font-size: 14px;
  }

  .badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #f1e4ff;
    color: #9b4dff;
    font-size: 12px;
    font-weight: 700;
  }

  @media (max-width: 768px) {
    body {
      padding: 18px;
    }

    .card {
      padding: 24px 20px;
    }

    .header {
      flex-direction: column;
    }

    .table-card {
      overflow-x: auto;
    }

    table {
      min-width: 760px;
    }
  }
</style>

<div class="page-wrapper">
  <div class="card">

    <div class="header">
      <div class="header-left">
        <h1>Data Customer</h1>
        <p>Menampilkan seluruh data customer yang tersimpan di database.</p>
      </div>

      <div class="action-group">
        <a href="/customer/tambah1" class="btn btn-primary">+ Tambah Customer 1</a>
        <a href="/customer/tambah2" class="btn btn-secondary">+ Tambah Customer 2</a>
      </div>
    </div>

    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Provinsi</th>
            <th>Kota</th>
            <th>Foto</th>
            <th>Tipe Simpan</th>
          </tr>
        </thead>

        <tbody>
          @forelse($customer as $c)
            <tr>
              <td>{{ $c->idcustomer }}</td>
              <td><strong>{{ $c->nama }}</strong></td>
              <td>{{ $c->alamat }}</td>
              <td>{{ $c->provinsi }}</td>
              <td>{{ $c->kota }}</td>

              <td>
                <div class="photo-box">
                  @if($c->foto_path)
                    <img src="{{ asset($c->foto_path) }}" alt="Foto Customer">
                  @elseif($c->foto_blob)
                    <img src="data:image/jpeg;base64,{{ base64_encode($c->foto_blob) }}" alt="Foto Customer">
                  @else
                    No Photo
                  @endif
                </div>
              </td>

              <td>
                @if($c->foto_blob)
                  <span class="badge">BLOB</span>
                @elseif($c->foto_path)
                  <span class="badge">PATH</span>
                @else
                  <span class="badge">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7">
                <div class="empty-state">
                  Belum ada data customer.
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</div>