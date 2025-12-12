<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sahkan Email Anda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height:100vh;">
  <div class="text-center bg-white p-4 rounded shadow" style="max-width: 400px;">
    <h3 class="mb-3 text-success">📩 Sahkan Emel Anda</h3>
    <p>Kami telah menghantar pautan pengesahan ke emel anda.</p>

    @if (session('message'))
      <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
      @csrf
      <button type="submit" class="btn btn-success w-100 mb-3">Hantar Semula Email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn btn-outline-danger w-100">Log Keluar</button>
    </form>
  </div>
</body>
</html>
