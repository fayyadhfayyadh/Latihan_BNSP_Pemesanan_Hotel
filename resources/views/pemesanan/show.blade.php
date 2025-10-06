<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        nav {
            position: sticky;
            top: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: #343a40;
            z-index: 1000;
        }
        nav .logo {
            font-size: 20px;
            font-weight: bold;
            color: #fff;
        }
        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
            margin: 0;
            padding: 0;
        }
        nav ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 15px;
        }
        nav ul li a:hover {
            color: #ffc107;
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
            background: #ffc107;
            border-color: #ffc107;
        }
        .detail-table th {
            background-color: #343a40;
            color: white;
            width: 30%;
        }
    </style>
</head>
<body class="container py-4">

    <!-- Navbar -->
    <nav>
        <div class="logo">LUXURYHOTEL</div>
        <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="#">Rooms</a></li>
            <li><a href="{{ route('pemesanan.index') }}">Daftar Pemesanan</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <a href="{{ route('pemesanan.create') }}" class="book-btn">Book Now</a>
    </nav>

    <!-- Content -->
    <h2 class="mb-4 mt-4 text-center">Detail Pemesanan</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped detail-table">
            <tr>
                <th>Nama</th>
                <td>{{ $pemesanan->nama_pemesanan }}</td>
            </tr>
            <tr>
                <th>Nomor Identitas</th>
                <td>{{ $pemesanan->nomor_identitas }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $pemesanan->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Tipe Kamar</th>
                <td>{{ $pemesanan->tipe_kamar }}</td>
            </tr>
            <tr>
                <th>Harga per Malam</th>
                <td>Rp {{ number_format($pemesanan->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Tanggal Pemesanan</th>
                <td>{{ $pemesanan->tanggal_pemesanan }}</td>
            </tr>
            <tr>
                <th>Durasi Penginapan</th>
                <td>{{ $pemesanan->durasi_penginapan }} hari</td>
            </tr>
            <tr>
                <th>Breakfast</th>
                <td>
                    @if($pemesanan->termasuk_breakfast)
                        <span class="badge bg-success">Breakfast</span>
                    @else
                        <span class="badge bg-danger">Tidak Breakfast</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Total Biaya</th>
                <td><span class="badge bg-primary fs-6">Rp {{ number_format($pemesanan->total_biaya, 0, ',', '.') }}</span></td>
            </tr>
        </table>
    </div>

    <div class="text-center">
        <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</body>
</html>
