<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ayam Segar Pak Zack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  /* Betulkan saiz & kualiti paparan gambar carousel */
  .carousel-item img {
    height: 400px; /* ubah nilai ni ikut kesesuaian (contoh: 500, 600, 700px) */
    object-fit: cover; /* pastikan gambar tak herot */
  }
</style>
</head>
<body>

<!-- 🌟 Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <img src="{{ asset('images/logoayam.png') }}" alt="Logo Pak Zack" width="100" height="70" class="me-2 rounded-circle">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}"> Ayam Segar Pak Zack</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="{{ url('/menu') }}">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About Us</a></li>
        {{-- <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact Us</a></li> --}}
      </ul>
    
    @if(Auth::check() && Auth::user()->role === 'admin')
      <a href="{{ route('admin.products') }}" class="btn btn-outline-light me-2">Admin Dashboard</a>
    @endif
    
      <!-- 🔐 Auth Buttons -->
      <div class="d-flex">
        @guest
          <a href="{{ url('/auth') }}" class="btn btn-success">Sign In / Register</a>
        @else
          <a href="{{ url('/dashboard') }}" class="btn btn-outline-light me-2">My Account</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
          </form>
        @endguest
      </div>
    </div>
  </div>
</nav>

<!-- 🎞 Carousel -->
{{-- <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('images/iklan-ayam1.JPEG') }}" class="d-block w-100" alt="slide1">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/iklan-ayam2.JPEG') }}" class="d-block w-100" alt="slide2">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/iklan-ayam3.PNG') }}" class="d-block w-100" alt="slide3">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div> --}}
<div class="container py-5">
  <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="{{ asset('images/iklan-ayam1.JPEG') }}" class="d-block w-100 rounded shadow" alt="Gallery 1">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/iklan-ayam2.JPEG') }}" class="d-block w-100 rounded shadow" alt="Gallery 2">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/iklan-ayam3.PNG') }}" class="d-block w-100 rounded shadow" alt="Gallery 3">
      </div>

    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</div>


<!-- ✨ Tagline Section -->
<section class="py-5 text-center bg-light">
  <div class="container">
    <h2 class="fw-bold mb-3">Welcome To Ayam Segar Pak Zack Online Store</h2>
    <p class="lead mb-4">Enjoy a fast, clean, halal, and trusted fresh chicken purchasing experience by customers throughout Mersing.</p>
    <a href="{{ url('/menu') }}" class="btn btn-danger btn-lg px-4">Browse Our Menu</a>
  </div>
</section>

<!-- 🐔 Highlights Section -->
<section class="py-5">
  <div class="container text-center">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-4 border rounded shadow-sm h-100">
          <h5 class="fw-bold text-danger"> Fresh & Halal</h5>
          <p class="text-muted">All our products are guaranteed fresh and clean every day..</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 border rounded shadow-sm h-100">
          <h5 class="fw-bold text-danger"> Deliver To House</h5>
          <p class="text-muted">We offer fast delivery straight to your doorstep..</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 border rounded shadow-sm h-100">
          <h5 class="fw-bold text-danger"> Reasonable Price</h5>
          <p class="text-muted">High quality at an affordable price for everyone.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🔚 Footer -->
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
</body>
</html>
