<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Ayam Segar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .product-card img {
      height: 200px;
      object-fit: cover;
    }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <img src="{{ asset('images/logoayam.png') }}" alt="Logo Pak Zack" width="100" height="70" class="me-2 rounded-circle">
    <a class="navbar-brand fw-bold" href="#">Ayam Segar Pak Zack</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About Us</a></li>

        @guest
          <li class="nav-item"><a class="nav-link" href="{{ url('/auth') }}">My Orders</a></li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ url('/orders') }}">My Orders</a></li>
        @endguest
      </ul>

      @if(Auth::check() && Auth::user()->role === 'admin')
        <li class="nav-item">
          <a class="navbar-brand fw-bold" href="{{ route('admin.products') }}"> Admin Dashboard</a>
        </li>
      @endif

      @guest
        <a href="{{ url('/auth') }}" class="btn btn-warning"> Cart</a>
      @else
        <a href="{{ url('/cart') }}" class="btn btn-warning">
           Cart <span id="cart-count" class="badge bg-dark">0</span>
        </a>
      @endguest
    </div>
  </div>
</nav>

<!-- Products -->
<div class="container py-5">
  <h2 class="text-center mb-4">Fresh Chicken Product</h2>
  <div class="row g-4">

    @if($products->isEmpty())
      <p class="text-center text-muted">No Product Add For Now.</p>
    @else
      @foreach($products as $p)
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card product-card shadow-sm">
          <img src="{{ asset('images/' . $p->image) }}" class="card-img-top" alt="{{ $p->name }}">
          <div class="card-body text-center">
            <h5 class="card-title">{{ $p->name }}</h5>
            <p class="text-muted">{{ $p->description }}</p>
            <p class="fw-bold text-danger">RM {{ number_format($p->price, 2) }}</p>

            <form class="add-to-cart-form" action="{{ route('cart.add') }}" method="POST">
              @csrf
              <input type="hidden" name="item_name" value="{{ $p->name }}">
              <input type="hidden" name="price" value="{{ $p->price }}">
              <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
              <button type="submit" class="btn btn-success w-100">Add To Cart</button>
            </form>
          </div>
        </div>
      </div>
      @endforeach
    @endif

  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-light py-4">
  <div class="container text-center">

    <!-- 🐔 Slogan / Tagline -->
    <h5 class="fw-bold mb-3">Ayam Segar, Bersih & Halal Setiap Hari 🐔</h5>

    <!-- Seksyen ikon sosial media -->
    <div class="d-flex justify-content-center flex-wrap gap-4 mb-3">

      <!-- WhatsApp -->
      <div class="d-flex align-items-center">
        <img src="{{ asset('images/wassap.png') }}" alt="WhatsApp Logo" style="width: 40px; height: auto; margin-right: 10px;">
        <p class="mb-0">
          <strong>Hubungi Kami:</strong> 
          <a href="https://wa.me/601154359795" target="_blank" class="text-success text-decoration-none">
            +60 11-5435 9795
          </a>
        </p>
      </div>

      <!-- TikTok -->
      <div class="d-flex align-items-center">
        <img src="{{ asset('images/tiktok.png') }}" alt="TikTok Logo" style="width: 40px; height: auto; margin-right: 10px;">
        <p class="mb-0">
          <strong>TikTok:</strong> 
          <a href="https://www.tiktok.com/@syazai233" target="_blank" class="text-light text-decoration-none">
            @syazai233
          </a>
        </p>
      </div>

      <!-- Instagram -->
      <div class="d-flex align-items-center">
        <img src="{{ asset('images/ig.png') }}" alt="Instagram Logo" style="width: 40px; height: auto; margin-right: 10px;">
        <p class="mb-0">
          <strong>Instagram:</strong> 
          <a href="https://www.instagram.com/izan_mizan1" target="_blank" class="text-danger text-decoration-none">
            @izan_mizan1
          </a>
        </p>
      </div>
    </div>

    <!-- Garisan pemisah -->
    <hr class="border-secondary w-50 mx-auto">

    <!-- 🏠 Alamat & Waktu Operasi -->
    <div class="mb-3">
      <p class="mb-1"><strong>Address:</strong> Kampung Paya Tinggal, 86800 Mersing, Johor</p>
      <p class="mb-1"><strong>Open Operation:</strong> Every Day (7.00 a.m – 5.00 p.m)</p>
      <p class="mb-0"><strong>Email:</strong> 
        <a href="mailto:mizanimordani139@gmail.com@gmail.com" class="text-info text-decoration-none">
          mizanimordani139@gmail.com
        </a>
      </p>
    </div>

    <!-- Garisan pemisah kecil -->
    <hr class="border-secondary w-50 mx-auto">

    <!-- Hak cipta -->
    <p class="mb-0 mt-3">&copy; 2025 Ayam Segar Pak Zack. Develop By Politeknik Mersing Student.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@if(auth()->check())
<script>
document.addEventListener('DOMContentLoaded', () => {
  const cartCount = document.getElementById('cart-count');

  async function updateCartCount() {
    try {
      const res = await fetch('{{ route("cart.count") }}');
      const data = await res.json();
      cartCount.textContent = data.count;
    } catch (err) {
      console.error('Cart count error:', err);
    }
  }

  document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const formData = new FormData(form);
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value },
        body: formData
      });

      if (response.ok) {
        Swal.fire({
          icon: 'success',
          title: 'Sucessfull!',
          text: 'Product Have Been Add To Cart!',
          showConfirmButton: false,
          timer: 1200
        });
        updateCartCount();
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Something Wrong!',
          text: 'Failed To Purchase, Try Again.'
        });
      }
    });
  });

  updateCartCount();
  setInterval(updateCartCount, 10000);
});
</script>
@endif

</body>
</html>
