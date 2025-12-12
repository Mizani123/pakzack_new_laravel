<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Ayam Segar Pak Zack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .contact-img {
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">Ayam Segar Pak Zack</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About Us</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/contact') }}">Contact Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="bg-danger text-light text-center py-5">
  <div class="container">
    <h1 class="fw-bold">Hubungi Kami</h1>
    <p class="lead">Kami sedia membantu pelanggan setiap masa 📞</p>
  </div>
</section>

<!-- Contact Section -->
<div class="container py-5">
  <div class="row g-4">
    
    <!-- Contact Info -->
    <div class="col-lg-5">
      <h4 class="mb-3">Maklumat Perhubungan</h4>
      <p><strong>Alamat:</strong> Taman Mersing, Johor</p>
      <p><strong>Telefon:</strong> <a href="tel:+60123456789">+60 12-345 6789</a></p>
      <p><strong>Email:</strong> <a href="mailto:info@pakzack.com">info@pakzack.com</a></p>
      <p><strong>WhatsApp:</strong> <a href="https://wa.me/60123456789" target="_blank">Chat via WhatsApp</a></p>

      <!-- Google Map -->
      <div class="mt-4">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.284!2d103.839!3d2.450!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d0!2sMersing!5e0!3m2!1sen!2smy!4v1630000000000"
          width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>
    </div>

    <!-- Image -->
    <div class="col-lg-7">
      <img src="https://picsum.photos/800/400?random=30" alt="Contact Image" class="contact-img">
    </div>

  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-light text-center py-3">
  <p class="mb-0">&copy; 2025 Ayam Segar Pak Zack. Semua Hakcipta Terpelihara.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
