<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Ayam Segar Pak Zack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Admin Panel - Ayam Segar Pak Zack</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-light">Logout</button>
      </form>
    </div>
  </nav>

  <!-- Content -->
  <div class="container mt-5">
    <h3 class="mb-4 text-center fw-bold">📋 Senarai Order Pelanggan</h3>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
      <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>ID</th>
              <th>Nama Pelanggan</th>
              <th>Item</th>
              <th>Kuantiti</th>
              <th>Harga</th>
              <th>Status</th>
              <th>Tarikh Order</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
              <tr class="text-center">
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->name ?? 'Tidak Dikenal' }}</td>
                <td>{{ $order->item_name }}</td>
                <td>{{ $order->quantity }}</td>
                <td>RM {{ number_format($order->price, 2) }}</td>
                <td>
                  @if($order->status == 'menunggu')
                    <span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span>
                  @elseif($order->status == 'dalam proses')
                    <span class="badge bg-primary">{{ ucfirst($order->status) }}</span>
                  @elseif($order->status == 'selesai')
                    <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                  @elseif($order->status == 'dibatalkan')
                    <span class="badge bg-danger">{{ ucfirst($order->status) }}</span>
                  @endif
                </td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td>
                  <form method="POST" action="{{ route('orders.updateStatus', $order->id) }}">
                    @csrf
                    <select name="status" class="form-select form-select-sm d-inline-block w-auto">
                      <option value="menunggu" {{ $order->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                      <option value="dalam proses" {{ $order->status == 'dalam proses' ? 'selected' : '' }}>Dalam Proses</option>
                      <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                      <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary ms-2">Kemaskini</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted">❌ Tiada order buat masa ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 Ayam Segar Pak Zack. Semua Hak Cipta Terpelihara.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
