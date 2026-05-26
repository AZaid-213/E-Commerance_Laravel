<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <section id="Header">
        <h4>𝕫𝕫𝕝</h4>
        <div>
            <ul id="navbar">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('admin.products') }}">Products</a></li>
                <li><a href="{{ route('admin.sales') }}">Sales</a></li>
                <li><a class="active" href="{{ route('products.create') }}">Add Product</a></li>
                <li><a href="#"><i class="fa-solid fa-user"></i> {{ Auth::user()->name }}</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0;">
                            <i class="fa-solid fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
                <li><a href="{{ route('cart.index') }}"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <a href="#" id="close"><i class="far fa-times"></i></a>
            </ul>
        </div>
        <div id="mobile"> 
            <i class="fa-solid fa-cart-shopping"></i>
            <i id="bar" class="fas fa-outdent"></i>
        </div>
    </section>

    <section id="page-header" class="section-p1">
        <h2>Add New Product</h2>
        <p>Add products to your store</p>
    </section>

    <section class="section-p1">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                
                <div class="col-md-6">
                    <label for="name" class="form-label">Product Name *</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="col-md-6">
                    <label for="brand" class="form-label">Brand</label>
                    <input type="text" class="form-control" id="brand" name="brand" value="{{ old('brand') }}">
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label">Price *</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
                </div>

                <div class="col-md-6">
                    <label for="quantity" class="form-label">Quantity *</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity', 0) }}" required min="0">
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="image" class="form-label">Product Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                    <small class="form-text text-muted">Upload an image or use default image path below. Recommended size: 400x400px</small>
                    <div id="imagePreview" style="margin-top: 10px;"></div>
                </div>

                <div class="col-md-6">
                    <label for="image_path" class="form-label">Or Use Image Path (e.g., img/p1.jpeg)</label>
                    <input type="text" class="form-control" id="image_path" name="image_path" value="{{ old('image_path') }}" placeholder="img/p1.jpeg">
                </div>

                <div class="col-md-6">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-control" id="category" name="category">
                        <option value="clothing" {{ old('category') == 'clothing' ? 'selected' : '' }}>Clothing</option>
                        <option value="shoes" {{ old('category') == 'shoes' ? 'selected' : '' }}>Shoes</option>
                        <option value="accessories" {{ old('category') == 'accessories' ? 'selected' : '' }}>Accessories</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Available Colors</label>
                    <div class="row">
                        @foreach(['Red', 'Blue', 'Green', 'Black', 'White', 'Yellow', 'Pink', 'Purple'] as $color)
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="colors[]" value="{{ $color }}" id="color_{{ strtolower($color) }}">
                                <label class="form-check-label" for="color_{{ strtolower($color) }}">
                                    <span class="color-preview" style="background-color: {{ strtolower($color) }}; width: 20px; height: 20px; display: inline-block; border: 1px solid #ccc; margin-right: 5px;"></span>
                                    {{ $color }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Available Sizes</label>
                    <div class="row">
                        @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                        <div class="col-md-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sizes[]" value="{{ $size }}" id="size_{{ strtolower($size) }}">
                                <label class="form-check-label" for="size_{{ strtolower($size) }}">
                                    {{ $size }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary normal">Add Product</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary normal">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </section>

    <script>
        const bar = document.getElementById('bar');
        const close = document.getElementById('close');
        const nav = document.getElementById('navbar');
        if(bar){
            bar.addEventListener('click',()=>{
                nav.classList.add('active');
            })
        }
        if(close){
            close.addEventListener('click',()=>{
                nav.classList.remove('active');
            })
        }

        // Image preview function
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'image-preview';
                    img.style.maxWidth = '200px';
                    img.style.maxHeight = '200px';
                    img.style.objectFit = 'cover';
                    img.style.borderRadius = '10px';
                    img.style.border = '2px solid #ddd';
                    img.style.marginTop = '10px';
                    preview.appendChild(img);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Auto-resize uploaded images (client-side preview)
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Check file size (limit to 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Image size should be less than 2MB');
                    e.target.value = '';
                    document.getElementById('imagePreview').innerHTML = '';
                    return;
                }
                
                // Check file type
                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file');
                    e.target.value = '';
                    document.getElementById('imagePreview').innerHTML = '';
                    return;
                }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

