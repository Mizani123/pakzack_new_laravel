<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Urus Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">Product Management (Admin)</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <!-- Navbar untuk Admin -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">Admin Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="adminNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}">Menu</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders') }}">List Orders</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('admin.products') }}">Product</a></li>
        </ul>

        <!-- Butang Logout -->
        <form action="{{ route('logout') }}" method="POST" class="d-flex">
          @csrf
          <button type="submit" class="btn btn-danger"> Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- ✅ Form Tambah Produk -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-dark text-white">Add New Product</div>
    <div class="card-body">
      <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Price (RM)</label>
            <input type="number" name="price" step="0.01" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
          </div>
          <div class="col-12 text-end">
            <button type="submit" class="btn btn-success px-4">+ Add Product</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- ✅ Senarai Produk -->
  <div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">Product List</div>
    <div class="card-body table-responsive">
      @if($products->isEmpty())
        <p class="text-center text-muted mb-0">No Product For Now</p>
      @else
        <table class="table table-bordered align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Image</th>
              <th>Name</th>
              <th>Price (RM)</th>
              <th>Description</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $product)
            <tr>
              <td>{{ $product->id }}</td>
              <td>
                @if($product->image)
                  <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" width="80">
                @else
                  <em>Tiada Gambar</em>
                @endif
              </td>
              <td>{{ $product->name }}</td>
              <td>RM {{ number_format($product->price, 2) }}</td>
              <td>{{ $product->description }}</td>
              <td>
                <!-- Edit -->
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mb-2">
                  @csrf
                  <input type="text" name="name" value="{{ $product->name }}" class="form-control mb-1" required>
                  <input type="number" name="price" value="{{ $product->price }}" step="0.01" class="form-control mb-1" required>
                  <input type="file" name="image" class="form-control mb-1">
                  <textarea name="description" class="form-control mb-1">{{ $product->description }}</textarea>
                  <button type="submit" class="btn btn-sm btn-primary"> Update</button>
                </form>

                <!-- Delete -->
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Padam produk ini?')">Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
