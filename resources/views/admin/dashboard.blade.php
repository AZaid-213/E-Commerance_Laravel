<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ZZL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0;
        }
        .stat-card p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .stat-card.success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .stat-card.info { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.danger { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .tab-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .nav-tabs .nav-link {
            border: none;
            color: #666;
            font-weight: 600;
            padding: 15px 25px;
        }
        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
        }
    </style>
</head>
<body>
    <section id="Header">
        <h4>𝕫𝕫𝕝 Admin</h4>
        <div>
            <ul id="navbar">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li><a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a></li>
                <li><a href="{{ route('admin.products') }}">Products</a></li>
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
            <h2 class="mb-4"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h2>
            
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card success">
                        <h3>{{ $totalProducts }}</h3>
                        <p><i class="fas fa-box"></i> Total Products</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card info">
                        <h3>{{ $totalOrders }}</h3>
                        <p><i class="fas fa-shopping-cart"></i> Total Orders</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card warning">
                        <h3>{{ $totalItemsSold }}</h3>
                        <p><i class="fas fa-shopping-bag"></i> Items Sold</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card danger">
                        <h3>${{ number_format($totalRevenue, 2) }}</h3>
                        <p><i class="fas fa-dollar-sign"></i> Total Revenue</p>
                    </div>
                </div>
            </div>

            <ul class="nav nav-tabs mt-4" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#addProduct">
                        <i class="fas fa-plus-circle"></i> Add New Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#topProducts">
                        <i class="fas fa-chart-line"></i> Top Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#recentOrders">
                        <i class="fas fa-clock"></i> Recent Orders
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <div id="addProduct" class="tab-pane fade show active">
                    <h4 class="mb-4"><i class="fas fa-plus"></i> Add New Product</h4>
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Product Name *</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" class="form-control" name="brand" value="{{ old('brand') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price *</label>
                            <input type="number" step="0.01" class="form-control" name="price" value="{{ old('price') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity *</label>
                            <input type="number" class="form-control" name="quantity" value="{{ old('quantity', 0) }}" required min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Or Image Path (e.g., img/p1.jpeg)</label>
                            <input type="text" class="form-control" name="image_path" value="{{ old('image_path') }}" placeholder="img/p1.jpeg">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Product</button>
                            <a href="{{ route('admin.products') }}" class="btn btn-secondary">View All Products</a>
                        </div>
                    </form>
                </div>

                <div id="topProducts" class="tab-pane fade">
                    <h4 class="mb-4"><i class="fas fa-trophy"></i> Top Selling Products</h4>
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td><span class="badge bg-success">{{ $item->total_sold }}</span></td>
                                <td><strong>${{ number_format($item->revenue, 2) }}</strong></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center">No sales yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="recentOrders" class="tab-pane fade">
                    <h4 class="mb-4"><i class="fas fa-list"></i> Recent Orders</h4>
                    <div style="max-height: 400px; overflow-y: auto;">
                        @forelse($recentOrders as $order)
                        <div class="border-bottom p-3">
                            <strong>{{ $order->product->name }}</strong><br>
                            <small>User: {{ $order->user->name }} | Qty: {{ $order->quantity }} | Total: ${{ number_format($order->total, 2) }}</small><br>
                            <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                        </div>
                        @empty
                        <p class="text-center">No orders yet</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
