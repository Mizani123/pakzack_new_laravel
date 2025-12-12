<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">My Orders</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-light">Logout</button>
      </form>
    </div>
  </nav>

  <div class="container mt-4">
    <h3 class="mb-3 text-center">Senarai Order Anda</h3>

    <div class="text-end mb-3">
      <a href="{{ route('menu') }}" class="btn btn-danger">← Kembali ke Menu</a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
      <div class="card-body table-responsive">
        @if($orders->count() > 0)
          <table class="table table-bordered align-middle">
            <thead class="table-dark text-center">
              <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Kuantiti</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Tarikh</th>
              </tr>
            </thead>
            <tbody>
              @foreach($orders as $order)
                @php 
                // $items = json_decode($order->items, true); 
                  $items = is_string($order->items) ? json_decode($order->items, true) : $order->items;
                @endphp
                <tr class="text-center align-top">
                  <td>{{ $order->id }}</td>

                  <td class="text-start">
                    @if($items)
                      <ul class="mb-0 list-unstyled">
                        @foreach($items as $item)
                          <li>
                            {{ $item['item_name'] ?? '-' }}
                          </li>
                        @endforeach
                      </ul>
                    @else
                      <em>Tiada item</em>
                    @endif
                  </td>

                  <td>
                    @if($items)
                      <ul class="mb-0 list-unstyled">
                        @foreach($items as $item)
                          <li>{{ $item['quantity'] }}</li>
                        @endforeach
                      </ul>
                    @endif
                  </td>

                  <td>
                    @if($items)
                      <ul class="mb-0 list-unstyled">
                        @foreach($items as $item)
                          <li>RM{{ number_format($item['price'], 2) }}</li>
                        @endforeach
                      </ul>
                    @endif
                  </td>

                  <td>
                    @if($order->status == 'menunggu')
                      <span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span>
                    @elseif($order->status == 'selesai')
                      <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                    @else
                      <span class="badge bg-info">{{ ucfirst($order->status) }}</span>
                    @endif
                  </td>

                  <td>{{ $order->created_at->timezone('Asia/Kuala_Lumpur')->format('Y-m-d H:i') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <p class="text-center">❌ Anda belum membuat sebarang order.</p>
        @endif
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
