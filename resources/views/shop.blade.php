<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - ZZL Store</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
    <section id="Header">
        <h4>𝕫𝕫𝕝</h4>
        
        <div>
            <ul id="navbar">
               <li><a  href="{{ route('index') }}">Home</a></li>
               <li><a class="active" href="{{ route('shop') }}">Shop</a></li>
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
               @auth
               <li><a href="{{ route('cart.index') }}"><i class="fa-solid fa-cart-shopping"></i></a></li>
               @else
               <li><a href="{{ route('signup') }}" title="Sign up to access cart"><i class="fa-solid fa-cart-shopping"></i></a></li>
               @endauth
               <a href="#" id="close"><i class="far fa-times"></i></a>
            </ul>
</div>
<div id="mobile"> 
    <a href="{{ route('cart.index') }}"><i class="fa-solid fa-cart-shopping"></i></a>
    <i id="bar" class="fas fa-outdent"></i>
</div>
    </section>

    <section id="page-header">
        <h2>#Stay Home</h2>
        <p>Save more with coupons & up to 70% off!</p>
    </section>


    <section id="product1" class="section-p1">
        <h2 id="A">Featured Products</h2>
        <p id="A">Summer Collection New Modern Design</p>
        <div class="container-fluid">
            <div class="row g-4">
                @forelse($products as $product)
                <div class="col-12 col-sm-6 col-md-6 col-lg-4" style="min-width: 400px;">
                    <div class="pro" data-url="{{ route('product.show', $product->id) }}" onclick="window.location.href=this.dataset.url" style="padding: 25px; margin-bottom: 20px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); transition: all 0.3s ease; background: white; min-width: 400px;">
                        @if($product->image && file_exists(public_path($product->image)))
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img" style="width: 100%; height: 400px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                        @else
                            <div class="product-image-placeholder" style="width: 100%; height: 400px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                <div class="placeholder-text" style="text-align: center; color: #6c757d;">
                                    <i class="fas fa-image" style="font-size: 64px; margin-bottom: 20px; display: block; color: #adb5bd;"></i>
                                    <span style="font-size: 18px; font-weight: 500;">{{ $product->name }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="des" style="padding: 0;">
                            <span style="color: #6c757d; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px; font-weight: 600;">{{ $product->brand ?? 'Brand' }}</span>
                            <h5 style="color: #343a40; font-size: 20px; margin: 10px 0; font-weight: 700; line-height: 1.4;">{{ $product->name }}</h5>
                            <div class="star" style="margin: 15px 0;">
                                <i class="fas fa-star" style="color: #ffc107; font-size: 16px; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; font-size: 16px; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; font-size: 16px; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; font-size: 16px; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; font-size: 16px; margin-right: 3px;"></i>
                            </div>
                            <h4 style="color: #28a745; font-size: 24px; font-weight: bold; margin: 15px 0;">${{ number_format($product->price, 2) }}</h4>
                            @if($product->quantity > 0)
                                <small style="color: green; font-size: 14px; font-weight: 500;">{{ $product->quantity }} left in stock</small>
                            @else
                                <small style="color: red; font-size: 14px; font-weight: 500;">Out of Stock</small>
                            @endif
                        </div>
                        @auth
                            @if($product->quantity > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display: inline;" onclick="event.stopPropagation();">
                                @csrf
                                <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50%; width: 50px; height: 50px; cursor: pointer; color: white; font-size: 20px; margin-top: 15px; box-shadow: 0 4px 15px rgba(102,126,234,0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </form>
                            @else
                            <button style="background: #dc3545; border: none; border-radius: 50%; width: 50px; height: 50px; cursor: not-allowed; color: white; font-size: 20px; margin-top: 15px; opacity: 0.6;" disabled>
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                            @endif
                        @else
                            <a href="{{ route('signup') }}" onclick="event.stopPropagation();" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50%; width: 50px; height: 50px; cursor: pointer; color: white; font-size: 20px; margin-top: 15px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(102,126,234,0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                                <i class="fa-solid fa-cart-plus"></i>
                            </a>
                        @endauth
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                        <i class="fas fa-box-open" style="font-size: 64px; color: #6c757d; margin-bottom: 20px;"></i>
                        <h3 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">No Products Available</h3>
                        <p style="color: #6c757d; font-size: 16px; margin-bottom: 30px;">We're working on adding amazing products to our collection. Check back soon!</p>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('products.create') }}" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(102,126,234,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                    <i class="fas fa-plus" style="margin-right: 10px;"></i>Add Products
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    <section id="pagination" class="section-p1" style="background: #f8f9fa; padding: 60px 0;">
        <div style="display: flex; justify-content: center; align-items: center; gap: 10px; flex-wrap: wrap;">
            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50%; font-weight: bold; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102,126,234,0.3);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                <i class="fas fa-chevron-left"></i>
            </a>
            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; background: white; color: #667eea; text-decoration: none; border-radius: 50%; font-weight: bold; border: 2px solid #667eea; transition: all 0.3s ease;" onmouseover="this.style.background='#667eea'; this.style.color='white'; this.style.transform='translateY(-3px)';">1</a>
            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; background: white; color: #6c757d; text-decoration: none; border-radius: 50%; font-weight: bold; border: 2px solid #e9ecef; transition: all 0.3s ease;" onmouseover="this.style.background='#667eea'; this.style.color='white'; this.style.borderColor='#667eea'; this.style.transform='translateY(-3px)';">2</a>
            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; background: white; color: #6c757d; text-decoration: none; border-radius: 50%; font-weight: bold; border: 2px solid #e9ecef; transition: all 0.3s ease;" onmouseover="this.style.background='#667eea'; this.style.color='white'; this.style.borderColor='#667eea'; this.style.transform='translateY(-3px)';">3</a>
            <span style="color: #6c757d; margin: 0 10px;">...</span>
            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; background: white; color: #6c757d; text-decoration: none; border-radius: 50%; font-weight: bold; border: 2px solid #e9ecef; transition: all 0.3s ease;" onmouseover="this.style.background='#667eea'; this.style.color='white'; this.style.borderColor='#667eea'; this.style.transform='translateY(-3px)';">10</a>
            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50%; font-weight: bold; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102,126,234,0.3);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        <div style="text-align: center; margin-top: 30px;">
            <p style="color: #6c757d; font-size: 16px;">
                <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                Showing 1-12 of 120 products
            </p>
        </div>
    </section>

    <section id="newsletter" class="section-p1" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-align: center; padding: 80px 0; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMDAgMTAwIj48ZGVmcz48cGF0dGVybiBpZD0ibmV3c2xldHRlci1wYXR0ZXJuIiB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMiIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjEpIi8+PGNpcmNsZSBjeD0iODAiIGN5PSI4MCIgcj0iMiIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjEpIi8+PGNpcmNsZSBjeD0iNTAiIGN5PSI1MCIgcj0iMS41IiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMSkiLz48Y2lyY2xlIGN4PSIzMCIgY3k9IjcwIiByPSIxIiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMSkiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSJ1cmwoI25ld3NsZXR0ZXItcGF0dGVybikiLz48L3N2Zz4='); opacity: 0.3;"></div>
        <div style="position: relative; z-index: 2; max-width: 800px; margin: 0 auto; padding: 0 20px;">
            <div class="newstext" style="margin-bottom: 40px;">
                <h4 style="font-size: 18px; margin-bottom: 15px; opacity: 0.9; text-transform: uppercase; letter-spacing: 2px;">
                    <i class="fas fa-envelope" style="margin-right: 10px; color: #ffd700;"></i>
                    Stay Connected
                </h4>
                <h2 style="font-size: 42px; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); font-weight: 800;">
                    Sign Up For Newsletters
                </h2>
                <p style="font-size: 18px; opacity: 0.9; line-height: 1.6;">
                    Get Email Updates about our latest shop and
                    <span style="color: #ffd700; font-weight: bold; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">special offers</span>.
                    <br>
                    <small style="font-size: 14px; opacity: 0.8; display: block; margin-top: 10px;">
                        <i class="fas fa-shield-alt" style="margin-right: 5px;"></i>
                        We respect your privacy. Unsubscribe at any time.
                    </small>
                </p>
            </div>
            <div class="form" style="max-width: 500px; margin: 0 auto;">
                <div style="display: flex; background: rgba(255,255,255,0.95); border-radius: 50px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.2); backdrop-filter: blur(10px);">
                    <input type="email" placeholder="Enter your email address" style="flex: 1; padding: 20px 25px; border: none; outline: none; font-size: 16px; background: transparent;">
                    <button class="normal" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 20px 35px; font-size: 16px; font-weight: bold; cursor: pointer; transition: all 0.3s ease; border-radius: 0 50px 50px 0;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 6px 20px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                        <i class="fas fa-paper-plane" style="margin-right: 8px;"></i>
                        Sign Up
                    </button>
                </div>
            </div>
            <div style="display: flex; justify-content: center; gap: 30px; margin-top: 50px; flex-wrap: wrap;">
                <div style="text-align: center;">
                    <i class="fas fa-gift" style="font-size: 32px; color: #ffd700; margin-bottom: 10px;"></i>
                    <p style="font-size: 14px; opacity: 0.9;">Exclusive Deals</p>
                </div>
                <div style="text-align: center;">
                    <i class="fas fa-truck" style="font-size: 32px; color: #ffd700; margin-bottom: 10px;"></i>
                    <p style="font-size: 14px; opacity: 0.9;">Free Shipping</p>
                </div>
                <div style="text-align: center;">
                    <i class="fas fa-headset" style="font-size: 32px; color: #ffd700; margin-bottom: 10px;"></i>
                    <p style="font-size: 14px; opacity: 0.9;">24/7 Support</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        const bar =document.getElementById('bar');
        const close =document.getElementById('close');
        const nav =document.getElementById('navbar');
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
    
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>