<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pemesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fdfcfb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container {
      background-color: #fffaf5;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
      max-width: 650px;
      margin: auto;
      border: 3px solid #d2a679;
    }

    h2 {
      color: #6b4226;
      text-align: center;
      margin-bottom: 25px;
    }

    .form-control, .form-select {
      border: 4px solid #d2a679;
      border-radius: 50px; /* sangat oval */
      padding: 12px 20px;
      font-size: 15px;
      transition: all 0.3s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
      border-color: #a86f42;
      box-shadow: 0 0 10px rgba(168, 111, 66, 0.4);
    }

    .btn-primary {
      background-color: #a86f42;
      border: none;
      border-radius: 50px;
      padding: 12px 25px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: #6b4226;
    }

    .btn-warning {
      background-color: #d2a679;
      border: none;
      border-radius: 50px;
      padding: 12px 25px;
      font-weight: bold;
      transition: 0.3s;
      color: white;
    }

    .btn-warning:hover {
      background-color: #a86f42;
    }

    .alert-danger {
      border-radius: 15px;
    }
  </style>
</head>
<body class="container py-5">

  <div class="form-container">
    <h2>Form Tambah Pemesanan</h2>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('pemesanan.store') }}" method="POST" id="formPemesanan">
      @csrf

      <div class="mb-3">
        <label class="form-label">Nama Pemesanan</label>
        <input type="text" name="nama_pemesanan" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nomor Identitas</label>
        <input type="text" name="nomor_identitas" class="form-control" maxlength="16" required>
        <small class="text-muted">Harus 16 digit angka</small>
      </div>

      <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
          <option value="">-- Pilih --</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Tipe Kamar</label>
        <select name="tipe_kamar" id="tipe_kamar" class="form-select" required>
          <option value="">-- Pilih Kamar --</option>
          <option value="Standart" data-harga="500000">Standart - Rp 500.000</option>
          <option value="Delux" data-harga="1000000">Delux - Rp 1.000.000</option>
          <option value="Family" data-harga="1500000">Family - Rp 1.500.000</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga per Malam</label>
        <input type="number" name="harga" id="harga" class="form-control" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Pemesanan</label>
        <input type="date" name="tanggal_pemesanan" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Durasi Penginapan (hari)</label>
        <input type="number" name="durasi_penginapan" id="durasi" class="form-control" required>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="termasuk_breakfast" id="breakfast" value="1">
        <label class="form-check-label" for="breakfast">
          Termasuk Breakfast (+Rp 50.000 / hari)
        </label>
      </div>

      <div class="mb-3">
        <label class="form-label">Total Biaya</label>
        <input type="number" name="total_biaya" id="total_biaya" class="form-control" readonly>
      </div>

      <button type="button" class="btn btn-warning mb-3" onclick="hitungTotal()">Hitung Total</button>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>

  <script>
    const tipeKamar = document.getElementById('tipe_kamar');
    const hargaInput = document.getElementById('harga');
    const durasiInput = document.getElementById('durasi');
    const breakfast = document.getElementById('breakfast');
    const totalBiaya = document.getElementById('total_biaya');

    tipeKamar.addEventListener('change', function () {
      let harga = this.options[this.selectedIndex].getAttribute('data-harga');
      hargaInput.value = harga;
    });

    function hitungTotal() {
      let harga = parseInt(hargaInput.value) || 0;
      let durasi = parseInt(durasiInput.value) || 0;
      let total = harga * durasi;

      if (breakfast.checked) {
        total += (50000 * durasi);
      }

      if (durasi > 3) {
        total = total - (total * 0.1);
      }

      totalBiaya.value = total;
    }
  </script>
</body>
</html>
