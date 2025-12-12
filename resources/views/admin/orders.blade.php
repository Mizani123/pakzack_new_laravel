<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customers Orders List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Admin Panel</a>
    <div class="d-flex">
      <a href="{{ route('admin.products') }}" class="btn btn-outline-light me-2">Back</a>
      {{-- <a href="{{ route('admin.orders') }}" class="btn btn-warning me-2">Senarai Pesanan</a> --}}
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
      </form>
    </div>
  </div>
</nav>

<div class="container">
  <h2 class="mb-4 text-center fw-bold">Customers Orders List</h2>

  @if (session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
  @endif

  @if ($orders->isEmpty())
    <div class="alert alert-info text-center"> No Order Found.</div>
  @else
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle shadow-sm">
        <thead class="table-dark text-center">
          <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Phone No</th>
            <th>Address</th>
            <th>Item</th>
            {{-- <th>Total (RM)</th> --}}
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        @foreach ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->name ?? 'Unknown' }}</td>
                <td>{{ $order->user->phone ?? '-' }}</td>
                <td>{{ $order->user->address ?? '-' }}</td>
                <td>
                    @php
                        // $items = json_decode($order->items, true);
                         $items = is_string($order->items) ? json_decode($order->items, true) : $order->items;
                    @endphp
                    @if($items)
                        <ul class="mb-0">
                            @foreach ($items as $item)
                                <li>
                                    {{ $item['item_name'] ?? 'Tiada Nama' }} 
                                    (x{{ $item['quantity'] ?? 1 }}) — RM{{ number_format($item['price'] ?? 0, 2) }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <em>Tiada item</em>
                    @endif
                </td>
                {{-- <td class="text-center">RM{{ number_format($order->total_price, 2) }}</td> --}}
                <td class="text-center">{{ ucfirst($order->status) }}</td>
                <td class="text-center">
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                    @csrf
                    <div class="input-group input-group-sm mb-2">
                    <select name="status" class="form-select">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-success">Update</button>
                    </div>
                </form>

                <!-- Butang WhatsApp -->
                @php
                $riderPhone = '601154359795';

                // decode items
                // $items = json_decode($order->items, true) ?: [];
                  $items = is_string($order->items) ? json_decode($order->items, true) : $order->items;

                // mula mesej
                $msg = "🚚 *Pesanan Baru dari Ayam Segar Pak Zack!*\n\n"
                    . "🧾 *Order ID:* #{$order->id}\n"
                    . "👤 *Nama:* " . ($order->user->name ?? 'Unknown') . "\n"
                    . "📞 *No Telefon:* " . ($order->user->phone ?? '-') . "\n"
                    . "🏠 *Alamat:* " . ($order->user->address ?? '-') . "\n\n"
                    . "🛒 *Item:*\n";

                // kira total berdasarkan setiap item (price * quantity)
                $calculatedTotal = 0.0;
                if (!empty($items)) {
                    foreach ($items as $it) {
                        $name = $it['item_name'] ?? 'Tiada Nama';
                        $qty  = isset($it['quantity']) ? (int)$it['quantity'] : 1;
                        $price = isset($it['price']) ? (float)$it['price'] : 0.0;
                        $lineTotal = $price * $qty;

                        $msg .= "- {$name} (x{$qty}) — RM" . number_format($price, 2) . " (RM" . number_format($lineTotal, 2) . ")\n";

                        $calculatedTotal += $lineTotal;
                    }
                } else {
                    $msg .= "(Tiada item)\n";
                }

                // gunakan jumlah yang dikira; fallback ke order->total jika ada dan lebih tepat
                $finalTotal = $calculatedTotal;
                if (empty($finalTotal) && isset($order->total)) {
                    $finalTotal = (float) $order->total;
                }

                $msg .= "\n💰 *Jumlah:* RM" . number_format($finalTotal, 2)
                    . "\n\nSila semak & teruskan penghantaran. Terima kasih!";
            @endphp

            <a href="https://wa.me/{{ $riderPhone }}?text={{ urlencode($msg) }}" target="_blank" class="btn btn-sm btn-primary">
            📩 Hantar ke WhatsApp Rider
            </a>

                </td>

            </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <div class="text-center mt-4">
    <a href="{{ route('admin.products') }}" class="btn btn-outline-dark"> <-Back To Product Management</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
