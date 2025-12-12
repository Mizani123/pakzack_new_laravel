<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Kedai Ayam Segar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <!-- Header -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Kedai Ayam Segar</a>
      <div>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h2 class="text-center mb-4">Selamat Datang, {{ $user->name }}</h2>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
      <!-- PROFIL -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-success text-white fw-bold">
            Maklumat Profil
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('dashboard.update') }}">
              @csrf
              <div class="mb-3">
                <label class="form-label">Nama Penuh</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="{{ $user->email }}" readonly>
              </div>

              <div class="mb-3">
                <label class="form-label">No. Telefon</label>
                <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
              </div>

              <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="2">{{ $user->address }}</textarea>
              </div>

              <button type="submit" class="btn btn-success w-100">Simpan Maklumat</button>
            </form>
          </div>
        </div>
      </div>

      <!-- PESANAN -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-warning fw-bold">
            Pesanan Saya
          </div>
          <div class="card-body">
            @if($orders->count() > 0)
              <ul class="list-group">
                @foreach($orders as $order)
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                      <strong>Order #{{ $order->id }}</strong><br>
                      <small>Status: {{ ucfirst($order->status) }}</small>
                    </div>
                    <span class="badge bg-success">{{ $order->created_at->format('d/m/Y') }}</span>
                  </li>
                @endforeach
              </ul>
            @else
              <p class="text-muted">Tiada pesanan buat masa ini.</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
