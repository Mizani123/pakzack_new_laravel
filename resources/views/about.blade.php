<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Ayam Segar Pak Zack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .process-step {
      text-align: center;
      margin-bottom: 40px;
    }
    .process-step img {
      width: 100%;
      max-width: 300px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <img src="{{ asset('images/logoayam.png') }}" alt="Logo Pak Zack" width="100" height="70" class="me-2 rounded-circle">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">Ayam Segar Pak Zack</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}">Menu</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/about') }}">About Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="bg-danger text-light text-center py-3">
  <div class="container">
    <h3 class="fw-bold">About Us</h3>
    <p class="lead">Proses ayam segar dari ladang hingga ke meja anda 🍗</p>
  </div>
</section>

<!-- Process Section -->
<div class="container py-5">
  <h2 class="text-center mb-5">Proses Kami</h2>
  <div class="row g-4">
    
    <div class="col-lg-4 col-md-6">
      <div class="process-step">
        <img src="{{ asset('images/about1.JPEG') }}" alt="Ayam Hidup">
        <h5 class="mt-3">Ayam Hidup</h5>
        <p>Ayam segar dari ladang, dijaga rapi.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="process-step">
        <img src="{{ asset('images/about2.JPEG') }}" alt="Sembelih Halal">
        <h5 class="mt-3">Sembelih Halal</h5>
        <p>Disembelih mengikut syariat Islam.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="process-step">
        <img src="{{ asset('images/about3.JPEG') }}" alt="Cuci & Bersih">
        <h5 class="mt-3">Cuci & Bersih</h5>
        <p>Dicuci bersih dan siap diproses.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="process-step">
        <img src="{{ asset('images/about4.JPEG') }}" alt="Packaging">
        <h5 class="mt-3">Packaging</h5>
        <p>Dibungkus kemas dan selamat.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="process-step">
        <img src="{{ asset('images/about5.JPEG') }}" alt="Delivery">
        <h5 class="mt-3">Delivery</h5>
        <p>Penghantaran pantas terus ke rumah anda.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="process-step">
        <img src="{{ asset('images/about6.JPEG') }}" alt="Sampai Customer">
        <h5 class="mt-3">Sampai Customer</h5>
        <p>Sedia dimasak, tinggal seasoning & goreng!</p>
      </div>
    </div>

  </div>
</div>

<!-- Gallery Section -->
<div class="container py-5">
  <h2 class="text-center mb-4">Galeri Kami</h2>
  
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
</body>
</html>
