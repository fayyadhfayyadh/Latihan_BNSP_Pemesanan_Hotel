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
