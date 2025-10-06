<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pemesanan</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: #fdfcfb;
    }

    /* Navbar Transparent */
    nav {
      position: fixed;
      top: 0;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 80px;
      background: rgba(0, 0, 0, 0.4); /* transparan hitam */
      z-index: 2000;
    }
    nav .logo {
      font-size: 20px;
      font-weight: 600;
      letter-spacing: 2px;
      color: #fff;
    }
    nav ul {
      display: flex;
      list-style: none;
      gap: 30px;
      margin: 0;
      padding: 0;
    }
    nav ul li a {
      text-decoration: none;
      color: #fff;
      font-size: 15px;
      transition: color 0.3s ease;
    }
    nav ul li a:hover {
      color: #d2a679; /* coklat susu saat hover */
    }
    .book-btn {
      border: 1px solid #fff;
      padding: 8px 18px;
      border-radius: 3px;
      text-decoration: none;
      color: #fff;
      transition: 0.3s;
    }
    .book-btn:hover {
      background: #d2a679;
      border-color: #d2a679;
      color: #fff;
    }

    /* Content */
    .container {
      padding: 120px 60px 40px; /* kasih jarak atas biar nggak ketutup navbar */
      max-width: 1100px;
      margin: auto;
    }
    h2 {
      margin-bottom: 25px;
      text-align: center;
      color: #6b4226;
    }

    /* Table Styling */
    .table-wrapper {
      background: #fffaf5;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
      overflow-x: auto;
      border: 3px solid #d2a679;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      border-radius: 15px;
      overflow: hidden;
    }
    table th, table td {
      border: 1px solid #e0c9a6;
      padding: 12px;
      text-align: center;
      font-size: 14px;
    }
    table th {
      background: #a86f42;
      color: white;
      font-size: 15px;
    }
    table tr:nth-child(even) {
      background: #fdf4eb;
    }
    table tr:hover {
      background: #ffe9c9;
      transition: 0.3s;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="logo">LUXURYHOTEL</div>
    <ul>
      <li><a href="{{ url('/') }}">Home</a></li>
      <li><a href="#">Rooms</a></li>
      <li><a href="{{ route('pemesanan.index') }}">Detail Pemesanan</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Contact</a></li>
    </ul>
    <a href="{{ route('pemesanan.create') }}" class="book-btn">Book Now</a>
  </nav>

  <!-- Content -->
  <div class="container">
    <h2>Daftar Pemesanan</h2>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Nomor Identitas</th>
            <th>Jenis Kelamin</th>
            <th>Tipe Kamar</th>
            <th>Tanggal Pemesanan</th>
            <th>Durasi</th>
            <th>Breakfast</th>
            <th>Total Biaya</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($pemesanans as $pemesanan)
          <tr>
            <td>{{ $pemesanan->id }}</td>
            <td>{{ $pemesanan->nama_pemesanan }}</td>
            <td>{{ $pemesanan->nomor_identitas }}</td>
            <td>{{ $pemesanan->jenis_kelamin }}</td>
            <td>{{ $pemesanan->tipe_kamar }}</td>
            <td>{{ $pemesanan->tanggal_pemesanan }}</td>
            <td>{{ $pemesanan->durasi_penginapan }} hari</td>
            <td>
              @if($pemesanan->termasuk_breakfast)
                Breakfast
              @else
                Tidak
              @endif
            </td>
            <td>Rp {{ number_format($pemesanan->total_biaya, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
