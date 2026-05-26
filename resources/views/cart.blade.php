<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .cart-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .cart-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .cart-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            position: sticky;
            top: 20px;
        }
        .quantity-input {
            width: 80px;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 5px;
            padding: 8px;
        }
        .remove-btn {
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .remove-btn:hover {
            background: #c0392b;
        }
        .purchase-btn {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            width: 100%;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .purchase-btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <section id="Header">
        <h4>𝕫𝕫𝕝</h4>
        <div>
            <ul id="navbar">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li><a href="{{ route('shop') }}">Shop</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                @auth
                    @if(Auth::user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @endif
                    <li><a href="#"><i class="fa-solid fa-user"></i> {{ Auth::user()->name }}</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0;">
                                <i class="fa-solid fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('signup') }}"><i class="fa-solid fa-user-plus"></i> Sign Up</a></li>
                    <li><a href="{{ route('login') }}"><i class="fa-solid fa-sign-in-alt"></i> Admin Login</a></li>
                @endauth
                <li><a class="active" href="{{ route('cart.index') }}"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <a href="#" id="close"><i class="far fa-times"></i></a>
            </ul>
        </div>
        <div id="mobile"> 
            <a href="{{ route('cart.index') }}"><i class="fa-solid fa-cart-shopping"></i></a>
            <i id="bar" class="fas fa-outdent"></i>
        </div>
    </section>

    <section id="page-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 0; text-align: center;">
        <h2 style="color: white; margin: 0;">Shopping Cart</h2>
        <p style="color: rgba(255,255,255,0.9); margin: 10px 0 0 0;">Review your items before checkout</p>
    </section>

    <section class="section-p1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($cartItems->count() > 0)
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <h3 class="mb-4"><i class="fas fa-shopping-bag"></i> Your Cart Items</h3>
                    @foreach($cartItems as $item)
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" 
                                     style="width: 100%; border-radius: 10px;">
                            </div>
                            <div class="col-md-4">
                                <h5 style="margin: 0 0 10px 0;">{{ $item->product->name }}</h5>
                                <p style="color: #666; margin: 5px 0;"><small>Brand: {{ $item->product->brand ?? 'N/A' }}</small></p>
                                @if($item->selected_color)
                                    @php
                                        $bgColor = strtolower($item->selected_color);
                                        $textColor = in_array($bgColor, ['white', 'yellow']) ? 'black' : 'white';
                                    @endphp
                                    <p style="margin: 5px 0;"><small><strong>Color:</strong> 
                                        <span style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>; padding: 2px 8px; border-radius: 3px; font-size: 11px;">{{ $item->selected_color }}</span>
                                    </small></p>
                                @endif
                                @if($item->selected_size)
                                    <p style="margin: 5px 0;"><small><strong>Size:</strong> <span class="badge bg-secondary">{{ $item->selected_size }}</span></small></p>
                                @endif
                                @if($item->product->quantity > 0)
                                    <span class="badge bg-success">{{ $item->product->quantity }} in stock</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </div>
                            <div class="col-md-2 text-center">
                                <strong style="color: #667eea; font-size: 20px;">${{ number_format($item->price, 2) }}</strong>
                                <p style="margin: 5px 0; color: #666;"><small>per item</small></p>
                            </div>
                            <div class="col-md-2 text-center">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                           min="1" max="{{ $item->product->quantity }}" 
                                           class="quantity-input" onchange="this.form.submit()">
                                </form>
                            </div>
                            <div class="col-md-2 text-center">
                                <strong style="color: #2ecc71; font-size: 20px;">${{ number_format($item->quantity * $item->price, 2) }}</strong>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="margin-top: 10px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="remove-btn" title="Remove item">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h3 class="mb-4"><i class="fas fa-receipt"></i> Order Summary</h3>
                        <div class="d-flex justify-content-between mb-3" style="font-size: 18px;">
                            <span>Subtotal:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3" style="font-size: 18px;">
                            <span>Shipping:</span>
                            <span style="color: #38ef7d;">FREE</span>
                        </div>
                        <hr style="border-color: rgba(255,255,255,0.3);">
                        <div class="d-flex justify-content-between mb-4" style="font-size: 24px; font-weight: bold;">
                            <span>Total:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <form action="{{ route('cart.purchase') }}" method="POST">
                            @csrf
                            <button type="submit" class="purchase-btn">
                                <i class="fas fa-credit-card"></i> Complete Purchase
                            </button>
                        </form>
                        <a href="{{ route('shop') }}" class="btn btn-light w-100 mt-3" style="border-radius: 10px;">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center" style="padding: 80px 20px;">
            <i class="fas fa-shopping-cart" style="font-size: 80px; color: #ddd; margin-bottom: 20px;"></i>
            <h3 style="color: #666;">Your cart is empty</h3>
            <p style="color: #999; margin: 20px 0;">Add some products to your cart to continue shopping.</p>
            <a href="{{ route('shop') }}" class="normal" style="padding: 15px 40px; font-size: 18px;">
                <i class="fas fa-shopping-bag"></i> Start Shopping
            </a>
        </div>
        @endif
    </section>

    <section id="newsletter" class="section-p1">
        <div class="newstext">
            <h4>Sign Up For NewsLetters</h4>
            <p>Get Email Update about our latest shop and <span>special offers</span>.</p>
        </div>
        <div class="form">
            <input type="text" placeholder="Your email adress">
            <button class="normal">Sign Up</button>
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
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
