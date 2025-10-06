<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Luxury Hotel</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: #f8f8f8;
      color: #333;
    }

    /* Navbar */
    nav {
      position: fixed;
      top: 0;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 80px;
      background: rgba(0, 0, 0, 0.4);
      z-index: 2000; /* penting supaya di atas hero overlay */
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
    }
    nav ul li a {
      text-decoration: none;
      color: #fff;
      font-size: 15px;
      transition: color 0.3s ease;
    }
    nav ul li a:hover {
      color: #d2a679;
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
    }

    /* Hero Section */
    .hero {
      height: 100vh;
      background: url("https://i.pinimg.com/1200x/d5/4f/16/d54f165565fd033a1585e6f9e171f9ce.jpg") center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      flex-direction: column;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 1; /* biar nggak nutupin navbar */
    }
    .hero-content {
      position: relative;
      z-index: 2; /* di atas overlay */
      max-width: 800px;
      padding: 20px;
      color: #fff;
    }
    .hero h1 {
      font-size: 50px;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 20px;
      margin-bottom: 30px;
    }
    .hero .btn {
      background: #d2a679;
      color: #fff;
      padding: 12px 30px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s ease;
    }
    .hero .btn:hover {
      background: #b88657;
    }

    /* Container Cards */
    .container {
      max-width: 1200px;
      margin: 50px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 30px;
    }
    .card {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .card-image {
      width: 100%;
      height: 250px;
      overflow: hidden;
      position: relative;
    }
    .card-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .card-badge {
      position: absolute;
      top: 15px;
      left: 15px;
      background: #d32f2f;
      color: white;
      padding: 8px 15px;
      border-radius: 30px;
      font-size: 13px;
      font-weight: bold;
    }
    .card-content {
      padding: 20px;
    }
    .card-title {
      font-size: 22px;
      margin: 0 0 10px;
      color: #333;
    }
    .card-description {
      font-size: 14px;
      color: #777;
      margin-bottom: 15px;
      line-height: 1.5;
    }
    .card-features {
      list-style: none;
      padding: 0;
      margin: 0 0 20px;
      font-size: 14px;
      color: #555;
    }
    .card-features li {
      margin-bottom: 8px;
    }
    .card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .price {
      font-size: 20px;
      font-weight: bold;
      color: #5d4037;
    }
    .price span {
      font-size: 14px;
      color: #888;
    }
    .card-btn {
      background: #5d4037;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 30px;
      transition: background 0.3s ease;
    }
    .card-btn:hover {
      background: #3e2723;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav>
    <div class="logo">LUXURYHOTEL</div>
    <ul>
      <li><a href="#">Home</a></li>
      <li><a href="#">Rooms</a></li>
      <li><a href="{{ route('pemesanan.index') }}" class="btn btn-info">Detail Pemesanan</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Contact</a></li>
    </ul>
    <a href="{{ route('pemesanan.create') }}" class="book-btn">Book Now</a>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
        <h1>Welcome To Our Luxury Rooms</h1>
        <p>Discover our world's #1 Luxury Room For VIP.</p>
        <a href="{{ route('pemesanan.create') }}" class="btn">BOOK NOW</a>
    </div>
  </section>

  <!-- Card Rooms Section -->
  <div class="container">
    <!-- Card 1 -->
    <div class="card">
      <div class="card-image">
        <img src="https://tse2.mm.bing.net/th/id/OIP.gx1Hm8eU6SefnXQytlmGvgHaDt?pid=Api&P=0&h=180" alt="Deluxe Room">
        <div class="card-badge">Deluxe</div>
      </div>
      <div class="card-content">
        <h3 class="card-title">Deluxe Room</h3>
        <p class="card-description">
          Kamar nyaman dengan fasilitas lengkap untuk pengalaman menginap menyenangkan.
        </p>
        <ul class="card-features">
          <li>Ukuran kamar 40m²</li>
          <li>1 King bed</li>
          <li>City view</li>
          <li>Free breakfast</li>
        </ul>
        <div class="card-footer">
          <div class="price">
            Rp 1.200.000 <span>/malam</span>
          </div>
          <a href="#" class="card-btn">Pesan</a>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="card">
      <div class="card-image">
        <img src="https://www.parkregiskriskin.ae/wp-content/uploads/2020/07/room-twin-bed-2520x1400.jpg" alt="Executive Suite">
        <div class="card-badge">Suite</div>
      </div>
      <div class="card-content">
        <h3 class="card-title">Executive Suite</h3>
        <p class="card-description">
          Nikmati ruang lebih luas dengan ruang tamu terpisah dan pelayanan premium.
        </p>
        <ul class="card-features">
          <li>Ukuran kamar 80m²</li>
          <li>1 King bed + living room</li>
          <li>Ocean view</li>
          <li>Free breakfast & dinner</li>
        </ul>
        <div class="card-footer">
          <div class="price">
            Rp 2.500.000 <span>/malam</span>
          </div>
          <a href="#" class="card-btn">Pesan</a>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="card">
      <div class="card-image">
        <img src="https://tse1.mm.bing.net/th/id/OIP.n4ZdKxKsZmDB1mlRr9d1TQHaEK?pid=Api&P=0&h=180" alt="Presidential Suite">
        <div class="card-badge">VIP</div>
      </div>
      <div class="card-content">
        <h3 class="card-title">Presidential Suite</h3>
        <p class="card-description">
          Kemewahan tertinggi dengan layanan butler 24 jam dan fasilitas eksklusif.
        </p>
        <ul class="card-features">
          <li>Ukuran kamar 120m²</li>
          <li>2 King beds + dining area</li>
          <li>360° panoramic view</li>
          <li>Free all meals & room service</li>
          <li>Private jacuzzi & butler service</li>
        </ul>
        <div class="card-footer">
          <div class="price">
            Rp 3.500.000 <span>/malam</span>
          </div>
          <a href="#" class="card-btn">Pesan</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
