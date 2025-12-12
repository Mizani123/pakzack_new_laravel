<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart - Ayam Segar Pak Zack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4"> Cart Anda</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($cartItems->isEmpty())
    <p class="text-muted">Empty Cart.</p>
  @else
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price (RM)</th>
            <th>Total (RM)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @php $total = 0; @endphp
          @foreach($cartItems as $item)
            @php $subtotal = $item->price * $item->quantity; $total += $subtotal; @endphp
            <tr>
              <td>{{ $item->item_name }}</td>
              <td>{{ $item->quantity }}</td>
              <td>{{ number_format($item->price, 2) }}</td>
              <td>{{ number_format($subtotal, 2) }}</td>
              <td>
                <form method="POST" action="{{ route('cart.remove', $item->id) }}" onsubmit="return confirm('Buang item ini dari cart?')">
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger"> Remove Product</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
      <!-- Button Clear Cart -->
      <form method="POST" action="{{ route('cart.clear') }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-warning"> Clear Cart</button>
      </form>

      <!-- Total -->
      <h4 class="mb-0">Total: <span class="text-danger">RM {{ number_format($total, 2) }}</span></h4>

    <a href="{{ url('/menu') }}" class="btn btn-success">
      Back To Menu
    </a>

     <!-- ✅ Checkout button direct ke page checkout -->
    <a href="{{ route('checkout.view') }}" class="btn btn-success">
      Proceed to Checkout
    </a>
    </div>
    <!-- ✅ Modal Confirmation -->
    <div class="modal fade" id="confirmCheckoutModal" tabindex="-1" aria-labelledby="confirmCheckoutLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h5 class="modal-title fw-bold" id="confirmCheckoutLabel">Confirmed Checkout</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <p class="mb-2">Are you sure you want to continue checkout?</p>
            <p class="text-muted small mb-0">Make sure all items and total prices are correct before continuing.</p>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <form method="POST" action="{{ route('checkout.process') }}">
              @csrf
              <button type="submit" class="btn btn-success">Yes, I'm Sure</button>
            </form>
          </div>
        </div>
      </div>
    </div>

  @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
