<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Senarai Pesanan Rider</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Rider Panel</a>
    <div class="d-flex">
      <a href="{{ route('rider.dashboard') }}" class="btn btn-outline-light me-2">Pesanan Saya</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
      </form>
    </div>
  </div>
</nav>

<div class="container">
  <h2 class="mb-4 text-center fw-bold">Senarai Pesanan Untuk Dihantar</h2>

  @if (session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
  @endif

  @if ($orders->isEmpty())
    <div class="alert alert-info text-center">❗ Tiada pesanan untuk dihantar hari ini.</div>
  @else
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle shadow-sm">
        <thead class="table-dark text-center">
          <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>No. Telefon</th>
            <th>Alamat</th>
            <th>Item</th>
            <th>Status</th>
            <th>Tindakan</th>
          </tr>
        </thead>
        <tbody>
        @foreach ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->name ?? 'Tidak Dikenali' }}</td>
                <td>{{ $order->user->phone ?? '-' }}</td>
                <td>{{ $order->user->address ?? '-' }}</td>
                <td>
                    @php
                        $items = json_decode($order->items, true);
                    @endphp
                    @if($items)
                        <ul class="mb-0">
                            @foreach ($items as $item)
                                <li>
                                    {{ $item['item_name'] ?? 'Tiada Nama' }} 
                                    (x{{ $item['quantity'] ?? 1 }})
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <em>Tiada item</em>
                    @endif
                </td>
                <td class="text-center">{{ ucfirst($order->status) }}</td>
                <td class="text-center">
                    <form method="POST" action="{{ route('orders.updateStatus', $order->id) }}">
                        @csrf
                        <div class="input-group input-group-sm">
                            <select name="status" class="form-select">
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Dalam Penghantaran</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <button type="submit" class="btn btn-success">Kemaskini</button>
                        </div>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <div class="text-center mt-4">
    <a href="{{ route('rider.dashboard') }}" class="btn btn-outline-primary">← Kembali ke Dashboard Rider</a>
  </div>
</div>

<footer class="bg-dark text-light text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 Ayam Segar Pak Zack Rider Panel</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
