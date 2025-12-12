<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - Ayam Segar Pak Zack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center"> Checkout</h2>

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <form method="POST" action="{{ route('payment.createBill') }}">
  @csrf

  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="name" class="form-control" 
           value="{{ Auth::user()->name ?? '' }}" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Phone No</label>
    <input type="text" name="phone" class="form-control" 
           value="{{ Auth::user()->phone ?? '' }}" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Address</label>
    <textarea name="address" class="form-control" rows="3" required>{{ Auth::user()->address ?? '' }}</textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Extra Note (Optional)</label>
    <textarea name="notes" class="form-control" rows="2"></textarea>
  </div>

  <div class="text-center">
    <button type="submit" class="btn btn-success w-50">Confirmed & Proceed Checkout</button>
  </div>
</form>

</div>

</body>
</html>
