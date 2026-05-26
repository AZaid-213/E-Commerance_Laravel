<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <section id="Header">
        <h4>𝕫𝕫𝕝 Admin</h4>
        <div>
            <ul id="navbar">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('admin.products') }}" class="active">Products</a></li>
                <li><a href="{{ route('admin.sales') }}">Sales</a></li>
                <li><a href="{{ route('products.create') }}">Add Product</a></li>
                <li><a href="#"><i class="fa-solid fa-user"></i> {{ Auth::user()->name }}</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0;">
                            <i class="fa-solid fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
                <a href="#" id="close"><i class="far fa-times"></i></a>
            </ul>
        </div>
    </section>

    <section class="section-p1">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Manage Products</h2>
                <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Product</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Colors</th>
                            <th>Sizes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td><img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="admin-product-image"></td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <br><small class="text-muted">{{ $product->category ?? 'clothing' }}</small>
                            </td>
                            <td>{{ $product->brand ?? 'N/A' }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>
                                @if($product->quantity > 0)
                                    <span class="badge bg-success">{{ $product->quantity }}</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td>
                                @if($product->colors && count($product->colors) > 0)
                                    @foreach($product->colors as $color)
                                        <span class="badge" style="background-color: {{ strtolower($color) }}; color: {{ in_array(strtolower($color), ['white', 'yellow']) ? 'black' : 'white' }}; margin: 2px;">{{ $color }}</span>
                                    @endforeach
                                @else
                                    <small class="text-muted">No colors</small>
                                @endif
                            </td>
                            <td>
                                @if($product->sizes && count($product->sizes) > 0)
                                    @foreach($product->sizes as $size)
                                        <span class="badge bg-secondary" style="margin: 2px;">{{ $size }}</span>
                                    @endforeach
                                @else
                                    <small class="text-muted">No sizes</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm me-2"><i class="fas fa-edit"></i> Edit</a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center">No products found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

